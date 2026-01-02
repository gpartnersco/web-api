<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseMessage;
use App\Helpers\Validator;
use App\Http\Requests\AdminRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\GenericFilterCollection;
use App\Http\Services\LogService;
use App\Models\AccessLevel;
use App\Models\Admin;
use App\Models\Log;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    private function CheckRestrictedParameter(array $data)
    {
        $admin = new Admin();
        $whitelist = $admin->getFillable();
        $whitelist[] = 'password_confirmation';
        return Validator::CheckRestrictedParameter($data, $whitelist);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(
            DB::table('admin')
                ->join('access_level', 'access_level.ID', '=', 'admin.ID_access_level')
                ->select('admin.ID as ID', 'username', 'name as access_level_name', 'priority as access_priority')
                ->get()
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function register(AdminRequest $request): JsonResponse
    {
        $postData = $request->post();

        $error = $this->CheckRestrictedParameter($postData);
        if ($error !== null) return $error;

        $postData['password'] = Hash::make($request['password']);
        $admin = Admin::create($postData);

        $accessLevel = AccessLevel::find($admin->ID_access_level);
        $token = $admin->createToken($admin->username."'s token", [$accessLevel->name]);

        LogService::AddLog($request->user()->ID, "Created new admin $admin->username (ID: $admin->ID) with access level $accessLevel->name");

        return ResponseMessage::Send('Successfully registered', 201, [
            'token' => $token->plainTextToken,
            'role' => $accessLevel->name,
            'priority' => $accessLevel->priority
        ]);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $postData = $request->post();

        $error = Validator::CheckRestrictedParameter($postData, ['username', 'password']);
        if ($error !== null) return $error;

        $admin = Admin::where('username', $postData['username'])->first();

        if (empty($admin) || !Hash::check($postData['password'], $admin->password))
        {
            return ResponseMessage::Send("You entered wrong username or password!", 404);
        }

        if (Hash::needsRehash($admin->password))
        {
            $admin->password = Hash::make($postData['password']);
            $admin->save();
        }

        $accessLevel = AccessLevel::find($admin->ID_access_level);
        $token = $admin->createToken($admin->username."'s token", [$accessLevel->name]);

        return ResponseMessage::Send('Successfully logged in', 200, [
            'token' => $token->plainTextToken,
            'role' => $accessLevel->name,
            'priority' => $accessLevel->priority
        ]);
    }

    public function getRole(Request $request)
    {
        $admin = $request->user();
        $accessLevel = AccessLevel::find($admin->ID_access_level);

        return ResponseMessage::Send("Retrieved data", 200, [
            'access_level_name' => $accessLevel->name,
            'access_level_priority' => $accessLevel->priority
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return ResponseMessage::Send('Successfully logged out');
    }

    public function terminate(Request $request): JsonResponse
    {
        $request->user()->tokens()->delete();

        return ResponseMessage::Send('Successfully logged out');
    }

    public function show(int $id): JsonResponse
    {
        $admin = Admin::find($id);

        if (empty($admin))
        {
            return ResponseMessage::Send("There is no admin with ID: $id", 404);
        }

        return ResponseMessage::Send('Retrieved data', 200, $admin->toArray());
    }

    public function update(AdminRequest $request, int $id): JsonResponse
    {
        $postData = $request->post();

        $error = $this->CheckRestrictedParameter($postData);
        if ($error !== null) return $error;

        $admin = Admin::find($id);

        if (empty($admin))
        {
            return ResponseMessage::Send("There is no admin with ID: $id", 404);
        }

        if (isset($postData['username']) && $postData['username'] !== $admin->username)
        {
            $existingUser = Admin::where('username', $postData['username'])->first();
            if (!empty($existingUser))
            {
                return ResponseMessage::Send("The username is already taken!", 400);
            }

            $admin->username = $postData['username'];
        }

        if (isset($postData['password']))
        {
            $admin->password = Hash::make($postData['password']);
        }

        if (isset($postData['ID_access_level']))
        {
            $admin->ID_access_level = $postData['ID_access_level'];
        }
        $admin->save();

        LogService::AddLog($request->user()->ID, "Update admin $admin->username (ID: $admin->ID)");

        return ResponseMessage::Send("OK", 201);
    }

    public function changePassword(Request $request): JsonResponse
    {
        $request->validate([
            'password' => 'required|confirmed|string|min:8',
            'password_confirmation' => 'required',
        ]);

        $postData = $request->post();

        $error = Validator::CheckRestrictedParameter($postData, ['password', 'password_confirmation']);
        if ($error !== null) return $error;

        $admin = $request->user();
        $admin->password = Hash::make($postData['password']);
        $admin->save();

        return ResponseMessage::Send("OK", 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $admin = Admin::find($id);

        if (empty($admin))
        {
            return ResponseMessage::Send("There is no admin with ID: $id", 404);
        }

        LogService::AddLog($request->user()->ID, "Deleted admin $admin->username (ID: $admin->ID)");

        Log::where('ID_admin', $id)
            ->update([
                'ID_admin' => NULL
            ]);

        $admin->delete();
        return ResponseMessage::Send("OK");
    }
}
