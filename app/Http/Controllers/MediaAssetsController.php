<?php

namespace App\Http\Controllers;

use Throwable;
use App\Models\User;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\Comment;
use App\Models\IbOffer;
use App\Models\Complaint;
use App\Models\Application;
use App\Models\Transaction;
use App\Helpers\CacheHelper;
use App\Models\CampaignLead;
use App\Models\UserDocument;
use Illuminate\Http\Request;
use App\Models\TemporaryData;
use App\Models\PartnershipLead;
use App\Helpers\CustomUrlGenerator;
use App\Models\TransactionAttachement;
use Illuminate\Support\Facades\Storage;
use App\Models\CompanyHoldersOwnersDocument;
use Illuminate\Support\Str;

class MediaAssetsController extends Controller
{
    public function publicAssets(Request $request)
    {
        try {
            $file = $request->query('f');

            // Check if the file is provided
            if (!$file || !is_string($file)) {
                return response('File not found or invalid file path!', 404);
            }

            $rootPath = $this->getRootPath($file);
            $isPublic = in_array($rootPath, CustomUrlGenerator::PUBLIC_PATHS);

            if (!$isPublic) {
                return response('Unauthorized access, media is not publicly accessible!', 403);
            }

            return $this->returnFileFromStorage($file);
        } catch (Throwable $e) {
            return response('Fail: File not found or invalid file path!', 404);
        }
    }

    public function privateAssets(Request $request)
    {
        try {
            $file = $request->query('f');

            // Check if the file is provided
            if (!$file) {
                return response('File not found or invalid file path!', 404);
            }

            // Check if the user is authenticated
            $currentUser = $request->user();
            if (!$currentUser) {
                return response('No logged in user, unauthorized access!', 403);
            }

            $rootPath = $this->getRootPath($file);
            $isPrivate = in_array($rootPath, CustomUrlGenerator::PRIVATE_PATHS);

            // Check if the file is private and the user is authorized to access it
            if ($isPrivate) {
                if (!$this->isAuthorizedFile($currentUser, $file)) {
                    return response('Unauthorized access!', 403);
                }
            }

            return $this->returnFileFromStorage($file);
        } catch (Throwable $e) {
            return response('Fail: File not found or invalid file path!', 404);
        }
    }

    private function returnFileFromStorage(string $file)
    {
        if (!Storage::exists($file)) {
            return response('File not found or invalid file path!', 404);
        }

        $contentType = Storage::mimeType($file) ?: 'application/octet-stream';
        $fileContent = Storage::get($file);

        if (Str::contains($contentType, 'image')) {
            return response($fileContent)
                ->header('Content-Type', $contentType)
                ->header('Content-Disposition', 'inline; filename="' . basename($file) . '"');
        }

        return response($fileContent)->header('Content-Type', $contentType);
    }

    private function isAuthorizedFile(User $user, string $fullPath): bool
    {
        $rootPath = $this->getRootPath($fullPath);
        $filePath = $this->getFilePath($fullPath);

        $filePath = $this->getRelativePathUnderRoot($fullPath, $rootPath);
        if (!$filePath) {
            return false;
        }

        return resolve(CacheHelper::class)->remember(
            key: "media-resources:{$user->id}:{$rootPath}:" . md5($filePath),
            tags: ['media-resources'],
            ttl: now()->addDay(),
            callback: function () use ($rootPath, $filePath) {
                $applicationId = null;

                switch ($rootPath) {
                    case 'user-documents':
                        // First, try to get the application ID from UserDocument
                        $applicationId = UserDocument::query()
                            ->where('path', $filePath)
                            ->join('users', 'users.id', '=', 'user_documents.user_id')
                            ->value('users.application_id');

                        // If not found in UserDocument, check CompanyHoldersOwnersDocument
                        if (!$applicationId) {
                            $document = CompanyHoldersOwnersDocument::query()
                                ->with(['companyHoldersOwners.company', 'companyHoldersOwners.user'])
                                ->firstWhere('path', $filePath);

                            if ($document) {
                                $applicationId = $document->companyHoldersOwners?->user?->application_id
                                    ?? $document->companyHoldersOwners?->company?->application_id;
                            }
                        }

                        // If still not found, check Orders JSON columns
                        if (!$applicationId) {
                            $applicationId = Order::query()
                                ->whereJsonContains('extra_data->upload_document', $filePath)
                                ->value('application_id');
                        }

                        // If still not found, check TemporaryData JSON columns
                        if (!$applicationId) {
                            $applicationId = TemporaryData::query()
                                ->where(function ($q) use ($filePath) {
                                    $q->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(new, '$.user_documents')) LIKE ?", ['%' . $filePath . '%'])
                                      ->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(old, '$.user_documents')) LIKE ?", ['%' . $filePath . '%']);
                                })
                                ->value('application_id');
                        }

                        break;

                    case 'tickets':
                        $applicationId = Ticket::query()
                            ->withAggregate('user', 'application_id')
                            ->firstWhere('attachment', $filePath)
                            ?->user_application_id
                            ?? User::query()
                                ->whereHas('tickets.ticketConversations.ticketConversationAttachments', function ($query) use ($filePath) {
                                    $query->where('path', $filePath);
                                })
                                ->value('application_id');

                        break;

                    case 'complaints':
                        $applicationId = Complaint::query()
                            ->withAggregate('user', 'application_id')
                            ->firstWhere('attachment', $filePath)
                            ?->user_application_id
                            ?? User::query()
                                ->whereHas('complaints.complaintConversations.complaintConversationAttachments', function ($query) use ($filePath) {
                                    $query->where('path', $filePath);
                                })
                                ->value('application_id');

                        break;

                    case 'ib-offers':
                        $applicationId = IbOffer::query()
                            ->firstWhere('offer_document', $filePath)
                            ?->application_id;

                        break;

                    case 'users':
                        $applicationId = User::query()
                            ->firstWhere('profile_pic', $filePath)
                            ?->application_id;

                        break;

                    case 'comments':
                        $commentable = Comment::query()
                            ->firstWhere('attachment', $filePath)
                            ?->commentable;

                        if ($commentable) {
                            $applicationId = match (get_class($commentable)) {
                                Ticket::class => $commentable->user?->application_id,
                                Application::class => $commentable->id,
                                Transaction::class => $commentable->application_id,
                                Order::class => $commentable->application_id,
                                PartnershipLead::class => $commentable->user?->application_id,
                                CampaignLead::class => $commentable->user?->application_id,
                                default => null,
                            };
                        }

                        break;

                    case 'attachments':
                    case 'receipts':
                        $applicationId = TransactionAttachement::query()
                            ->withAggregate('transaction', 'application_id')
                            ->firstWhere('attachement', $filePath)
                            ?->transaction_application_id;

                        break;

                    default:
                        $applicationId = null;
                }

                return $applicationId ? Application::isMyApplication($applicationId) : false;
            }
        );
    }

    private function getRelativePathUnderRoot(string $fullPath, string $rootPath): ?string
    {
        $clean = ltrim($fullPath, '/');

        // remove optional "storage/"
        if (Str::startsWith($clean, 'storage/')) {
            $clean = Str::after($clean, 'storage/');
        }

        // now it should start with "$rootPath/"
        if (!Str::startsWith($clean, $rootPath . '/')) {
            return null;
        }

        return Str::after($clean, $rootPath . '/');
    }

    private function getRootPath(string $path): ?string
    {
        $clean = ltrim($path, '/');
        if (Str::startsWith($clean, 'storage/')) {
            $clean = Str::after($clean, 'storage/');
        }

        $first = Str::before($clean, '/');

        return $first !== '' ? $first : null;
    }

    private function getFilePath(string $path): ?string
    {
        $pattern = '/\/([^\/]+)$/';

        return preg_match($pattern, $path, $matches) ? $matches[1] : null;
    }
}
