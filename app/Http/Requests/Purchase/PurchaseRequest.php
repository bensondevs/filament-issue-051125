<?php

namespace App\Http\Requests\Purchase;

use App\Http\Requests\Concerns\AuthenticatesOfficialSites;
use App\Http\Requests\Concerns\HasLeadCaptureInput;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;

class PurchaseRequest extends FormRequest
{
    use AuthenticatesOfficialSites;
    use HasLeadCaptureInput;

    public function authorize(): bool
    {
        return $this->isComingFromOfficialSites();
    }

    public function rules(): array
    {
        return [
            'product_id' => ['required', 'exists:products,id'],
            ...$this->getLeadCaptureInputRule(),
        ];
    }

    public function getProduct(): Product
    {
        $productId = $this->input('product_id');

        return Product::query()->findOrFail($productId);
    }
}
