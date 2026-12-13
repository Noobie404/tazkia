<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShipmentChargeRequest extends FormRequest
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
        $rules = [
            'from_distance' => 'required',
            'to_distance' => 'required',
            'cost' => 'required|numeric',
            'is_active' => 'boolean'
        ];
        return $rules;
    }

    public function messages()
    {
        return [

            'from_distance.required' => __('validation.required', ['attribute' => __('shipment_charge.from_distance')]),
            'to_distance.required' => __('validation.required', ['attribute' => __('shipment_charge.to_distance')]),
            'cost.required' => __('validation.required', ['attribute' => __('shipment_charge.cost')]),       
        ];
    }

}
