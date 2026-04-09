<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\AuthRepository;

class AuthController extends Controller
{
  protected $authRepo;

  public function __construct(AuthRepository $auth)
  {
      $this->authRepo = $auth;
  }

  public function login(Request $request)
  {
      $credentials = $request->only('email', 'password');
      return $this->authRepo->login($credentials);
  }
}
