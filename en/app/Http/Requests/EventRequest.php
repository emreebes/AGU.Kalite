<?php

namespace App\Http\Requests;

class EventRequest extends \Backpack\CRUD\app\Http\Requests\CrudRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // only allow updates if the user is logged in
        return backpack_auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
		return [
		            'title' => 'required|min:2|max:255',
		            'slug' => 'unique:events,slug,'.\Request::get('id'),
		            'content' => 'required|min:2',
                    'begin_date' => 'required|date',
                    'end_date' => 'required|date',
                    'location' => 'required|min:2',
		            'status' => 'required',
		            'category_id' => 'required',
		        ];
    }

    /**
     * Get the validation attributes that apply to the request.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            //
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     *
     * @return array
     */
    public function messages()
    {
        return [
            //
        ];
    }
}
