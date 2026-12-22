<?php
namespace App\Console\Commands;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
class CreateAdmin extends Command {
    protected $signature='tolet:admin';
    protected $description='Create a password + SMS OTP protected administrator';
    public function handle():int {
        $name=$this->ask('Name');$email=$this->ask('Email');$phone=$this->ask('Bangladesh mobile number (01XXXXXXXXX)');$password=$this->secret('Password (at least 12 characters)');$confirm=$this->secret('Confirm password');
        $v=Validator::make(compact('name','email','phone','password'),['name'=>'required|string|max:100','email'=>'required|email|unique:users,email','phone'=>['required','regex:/^01[3-9]\d{8}$/','unique:users,phone'],'password'=>'required|string|min:12|max:128']);
        if($v->fails()||$password!==$confirm){$this->error($v->errors()->first()?:'Password mismatch');return self::FAILURE;}
        $u=new User(compact('name','email','phone','password'));$u->forceFill(['role'=>'admin'])->save();$this->info('Administrator created. Visit /admin/login.');return self::SUCCESS;
    }
}
