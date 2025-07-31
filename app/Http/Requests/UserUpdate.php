<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserUpdate extends FormRequest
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
        return [
            'first_name' => 'required|string|min:2|max:50',
            'last_name' => 'required|string|min:2|max:50',
            'guardian_name' => 'required|string|min:2|max:100',
            'phone' => 'required|string|min:6|max:20',
            'phone2' => 'required|string|min:6|max:20',
            'student_cnic' => 'required|string|min:13|max:15',
            'guardian_cnic' => 'required|string|min:13|max:15',
            'email' => 'required|email|max:100|unique:users,id',
            'username' => 'sometimes|nullable|alpha_dash|min:8|max:100|unique:users',
            'photo' => 'sometimes|nullable|image|mimes:jpeg,gif,png,jpg|max:2048',
            'address' => 'required|string|min:6|max:120',
            'country_id' => 'required',
            'state_id' => 'required',
            'lga_id' => 'required'
        ];
    }

    public function attributes()
    {
        return  [
            'country_id' => 'Nationality',
            'state_id' => 'State',
            'lga_id' => 'City',
            'phone2' => 'Father/Guardian Phone',
        ];
    }
}
