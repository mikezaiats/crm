<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WithdrawalTransactionInternalSystemController extends Controller
{
    protected TransactionInternalSystemController $internalSystemController;

    private $user;

    public function __construct(TransactionInternalSystemController $internalSystemController)
    {
        $this->user = auth()->user();
        $this->internalSystemController = $internalSystemController;
    }

    public function index(Request $request)
    {
        return $this->internalSystemController->index($request, 'Withdrawal');
    }

    public function show($id)
    {
        return $this->internalSystemController->show($id, 'Withdrawal');
    }

    public function update(Request $request, $id)
    {
        abort_if(!$this->user->can('edit-withdrawal_transaction_internal_systems'), 403);

        return $this->internalSystemController->update($request, $id, 'Withdrawal');
    }
}
