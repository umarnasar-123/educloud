<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResignationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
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
            'reason' => 'required|min:10|max:750',
            'doc_file' => 'mimes:doc,docx,pdf|nullable'
        ];
    }

    public function attributes()
    {
        return [
            'reason' => 'reason',
            'doc_file' => 'document'
        ];
    }
}
