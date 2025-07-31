<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;
use App\Helpers\Qs;

class StudentRecordCreate extends FormRequest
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
            'gender' => 'required|string',
            'year_admitted' => 'required|string',
            'phone' => 'required|string|min:6|max:20',
            'student_cnic' => 'sometimes|nullable|string|min:13|max:15',
            'guardian_cnic' => 'sometimes|nullable|string|min:13|max:15',
            'email' => 'required|email|max:100|unique:users',
            'photo' => 'sometimes|nullable|image|mimes:jpeg,gif,png,jpg|max:2048',
            'address' => 'required|string|min:6|max:120',
            'bg_id' => 'sometimes|nullable',
            'country_id' => 'required',
            'state_id' => 'required',
            'lga_id' => 'required',
            'my_class_id' => 'required',
            'section_id' => 'required',
            'phone2' => 'required|string|min:6|max:20',
        ];
    }

    public function attributes()
    {
        return  [
            'section_id' => 'Section',
            'nal_id' => 'Nationality',
            'my_class_id' => 'Class',
            'dorm_id' => 'Dormitory',
            'country_id' => 'Nationality',
            'state_id' => 'State',
            'lga_id' => 'City',
            'bg_id' => 'Blood Group',
            'my_parent_id' => 'Parent',
        ];
    }

    protected function getValidatorInstance()
    {
        $input = $this->all();

        // Set my_parent_id to null since we removed it from the form
        $input['my_parent_id'] = NULL;

        $this->getInputSource()->replace($input);

        return parent::getValidatorInstance();
    }
}
