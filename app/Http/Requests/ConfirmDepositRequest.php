<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConfirmDepositRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tx_hash' => 'required|string|max:128',
            'address' => 'required|string|max:128',
            'currency' => 'required|string|max:20',
            'chain' => 'required|string|max:20',
            'amount' => 'required|decimal:0,18',
        ];
    }
}
