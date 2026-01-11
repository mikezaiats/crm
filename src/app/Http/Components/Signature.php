<?php

namespace App\Http\Components;

use App\Traits\WithCustomFileUploads;
use Illuminate\Http\UploadedFile;
use Livewire\Component;

class Signature extends Component
{
    use WithCustomFileUploads;

    public $name;

    public $email;

    public $phone;

    public $job_title;

    public $personal_image;

    public $post_code;

    public $site_url;

    public $desclamer;

    public $social_media;

    public $company_number;

    public $extension;

    public $personal_image_path;

    public $image_name;

    public function rules()
    {
        return [
            'name' => 'required|string|max:191',
            'email' => 'required|email:rfc,spoof,filter|max:191',
            'phone' => 'required|string|max:191',
            'post_code' => [
                'required',
                'string',
                'regex:/^\+?[0-9]{1,5}$/',
            ],
            'company_number' => 'required|string|max:191',
            'extension' => 'nullable|integer',
            'job_title' => 'required|string|max:191',
            'personal_image' => 'required|file|mimes:png,jpg,jpeg,gif|max:2048',
        ];
    }

    public function updatedPersonalImage()
    {
        $this->imageMask();

        $path = '/storage/uploads/';

        if (!is_local_env()) {
            $hash_name = $this->image_name;
            $file = new UploadedFile(
                public_path($path . $hash_name),
                $hash_name
            );

            $this->image_name = file_upload('/storage/uploads', $file);

            if (file_exists(public_path($path . $hash_name))) {
                unlink(public_path($path . $hash_name));
            }
        }

        $this->personal_image_path = is_local_env() ? asset_local($path . $this->image_name) : asset($path . $this->image_name);
    }

    public function imageMask()
    {
        $newwidth = 125;
        $newheight = 125;

        if (!is_local_env()) {
            $image_path = asset($this->personal_image->path());
        } else {
            $image_path = $this->personal_image->path();
        }

        $hash_name = $this->personal_image->hashName();

        $image_s = imagecreatefromstring(file_get_contents($image_path));
        $width = imagesx($image_s);
        $height = imagesy($image_s);
        $image = imagecreatetruecolor($newwidth, $newheight);

        imagealphablending($image, true);
        imagecopyresampled($image, $image_s, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);

        $mask = imagecreatetruecolor($newwidth, $newheight);
        $transparent = imagecolorallocate($mask, 255, 0, 0);
        imagecolortransparent($mask, $transparent);
        imagefilledellipse($mask, $newwidth / 2, $newheight / 2, $newwidth, $newheight, $transparent);

        $red = imagecolorallocate($mask, 0, 0, 0);
        imagecopymerge($image, $mask, 0, 0, 0, 0, $newwidth, $newheight, 100);
        imagecolortransparent($image, $red);
        imagefill($image, 0, 0, $red);

        imagepng($image, public_path('/storage/uploads/' . $hash_name));

        imagedestroy($image);
        imagedestroy($mask);
        $this->image_name = $hash_name;
    }

    public function mount()
    {
        $this->site_url = request()->getHost();
        $this->desclamer = trans_config('email_signature');
        $this->company_number = site_config('site_contact_phone');
    }

    public function render()
    {
        return view('components.signature');
    }
}
