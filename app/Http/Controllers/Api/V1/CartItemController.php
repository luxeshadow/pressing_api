<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreCartItemRequest;
use App\Actions\V1\ItemCart\CreateItemCartAction;
use Illuminate\Support\Facades\Auth;

class CartItemController extends Controller
{
    protected $cartItemAction;

    public function __construct(CreateItemCartAction $cartItemAction)
    {
        $this->cartItemAction = $cartItemAction;
    }

    public function createCartItem(StoreCartItemRequest $request)
    {
        $user = Auth::user();
        $token = $request->bearerToken();

        $cartItem = $this->cartItemAction->execute($request->validated(), $user->id);

        return response()->json([
            'status' => 'success',
            'data' => $cartItem,
            'user_id' => $user->id,
            'token' => $token,
        ], 201);
    }
}
