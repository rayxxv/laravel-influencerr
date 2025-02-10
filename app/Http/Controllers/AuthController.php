<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;

use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UserInfoRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class AuthController
{

    public function login(Request $request)
    {
        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();
            $scope = $request->input('scope');

            if($user->isInfluencer() && ($scope !== 'influencer' && $scope !== 'admin')) {
                return response([
                    'error' => 'Access Denied!'
                ], Response::HTTP_FORBIDDEN);
            }

            $token = $user->createToken($scope, [$scope])->accessToken;

            return [
                'token' => $token,
            ];
        }
        return response([
            'error' => 'invalid Credentials!',
        ], Response::HTTP_UNAUTHORIZED);
    }

    public function logout()
    {
        $cookie = Cookie::forget('jet');

        return \response([
            'message' => 'success'
        ])->withCookie($cookie);
    }

    public function register(RegisterRequest $request)
    {
        $user = User::create(
            $request->only('first_name', 'last_name', 'email', 'role_id')
            + ['password' => Hash::make($request->input('password')),
                'role_id' => 1,
                'is_influencer' => 1
            ]
        );

        return response($user, Response::HTTP_CREATED);
    }

    public function user()
    {
        $user = Auth::user();

        $resource = new UserResource($user);
        try{
            if (Auth::user()->isInfluencer()) {
                return $resource;
            }

            return $resource->additional([
                'data' =>[
                    'permissions' => $user->permissions()
                ]
            ]);
        }catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ], 500);
        }





    }



    public function updateInfo(UserInfoRequest $request)
    {

        $user = \Auth::user();

        $user->update($request->only('first_name', 'last_name', 'email'));

        return response(new UserResource($user), Response::HTTP_ACCEPTED);

    }

    public function updatePassword(UpdatePasswordRequest$request)
    {
        $user = \Auth::user();

        $user->update([
            'password' => Hash::make($request->input('password'))
        ]);

        return response($user, Response::HTTP_ACCEPTED);
    }


}
