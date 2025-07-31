<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;
use App\Helpers\Qs;

class StudentRecordUpdate extends FormRequest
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
            'phone' => 'required|string|min:6|max:20',
            'student_cnic' => 'sometimes|nullable|string|min:13|max:15',
            'guardian_cnic' => 'sometimes|nullable|string|min:13|max:15',
            'email' => 'required|email|max:100|unique:users,id',
            'photo' => 'sometimes|nullable|image|mimes:jpeg,gif,png,jpg|max:2048',
            'address' => 'required|string|min:6|max:120',
            'bg_id' => 'sometimes|nullable',
            'my_class_id' => 'required',
            'section_id' => 'required',
            'country_id' => 'required',
            'state_id' => 'required',
            'lga_id' => 'required',
            'phone2' => 'required|string|min:6|max:20',
        ];
    }

    public function attributes()
    {
        return  [
            'nal_id' => 'Nationality',
            'dorm_id' => 'Dormitory',
            'country_id' => 'Nationality',
            'state_id' => 'State',
            'lga_id' => 'City',
            'bg_id' => 'Blood Group',
            'my_parent_id' => 'Parent',
            'my_class_id' => 'Class',
            'section_id' => 'Section',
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
