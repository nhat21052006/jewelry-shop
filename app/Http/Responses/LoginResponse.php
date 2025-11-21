<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        // Sau khi đăng nhập thành công -> về trang bán hàng
        return redirect()->intended(route('shop.index'));
    }
}
