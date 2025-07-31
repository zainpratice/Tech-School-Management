<?php

namespace App\Http\Requests;

use App\Helpers\Qs;
use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $store =  [
            'name' => 'required|string|min:2|max:100',
            'guardian_name' => 'required|string|min:2|max:100',
            'password' => 'nullable|string|min:3|max:50',
            'user_type' => 'required',
            'gender' => 'required|string',
            'phone' => 'required|string|min:6|max:20',
            'phone2' => 'required|string|min:6|max:20',
            'student_cnic' => 'required|string|min:13|max:15',
            'guardian_cnic' => 'required|string|min:13|max:15',
            'email' => 'required|email|max:100|unique:users',
            'username' => 'sometimes|nullable|alpha_dash|min:8|max:100|unique:users',
            'photo' => 'sometimes|nullable|image|mimes:jpeg,gif,png,jpg|max:2048',
            'address' => 'required|string|min:6|max:120',
            'country_id' => 'required',
            'state_id' => 'required',
            'lga_id' => 'required',
        ];
        $update =  [
            'name' => 'required|string|min:2|max:100',
            'guardian_name' => 'required|string|min:2|max:100',
            'gender' => 'required|string',
            'phone' => 'required|string|min:6|max:20',
            'phone2' => 'required|string|min:6|max:20',
            'student_cnic' => 'required|string|min:13|max:15',
            'guardian_cnic' => 'required|string|min:13|max:15',
            'email' => 'required|email|max:100|unique:users,email,'.$this->user,
            'photo' => 'sometimes|nullable|image|mimes:jpeg,gif,png,jpg|max:2048',
            'address' => 'required|string|min:6|max:120',
            'country_id' => 'required',
            'state_id' => 'required',
            'lga_id' => 'required',
        ];
        return ($this->method() === 'POST') ? $store : $update;
    }

    public function attributes()
    {
        return  [
            'country_id' => 'Nationality',
            'state_id' => 'State',
            'lga_id' => 'City',
            'user_type' => 'User',
            'phone2' => 'Father/Guardian Phone',
        ];
    }

    protected function getValidatorInstance()
    {
        if($this->method() === 'POST'){
            $input = $this->all();

            $input['user_type'] = Qs::decodeHash($input['user_type']);

            $this->getInputSource()->replace($input);

        }

        if($this->method() === 'PUT'){
            $this->user = Qs::decodeHash($this->user);
        }

        return parent::getValidatorInstance();

    }
}
