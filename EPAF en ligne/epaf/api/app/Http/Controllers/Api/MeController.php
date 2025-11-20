<?php

namespace App\Http\Controllers\API;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\UserCollection;
use App\Http\Requests\UserStoreRequest;

use App\Http\Requests\UserUpdateRequest;
use Dotenv\Exception\ValidationException;


class MeController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
       //

    }


    /**
     * @param \App\Http\Requests\UserStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
        'photo' => 'nullable|image|max:2048',
        ]);
        $part = Auth::user()->id;
  
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $path = str::random(20).".".$request->photo->extension();
            $path = $request->file('photo')->storeAs('photo', $path,'public');
            $photopath =  env('APP_URL') . '/storage/' . $path;
        }

    $user = User::where('id', $part)
            ->update([
           'profile_photo_path' => $photopath
        ]);

        return json_encode($photopath);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\User $user
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, User $user)
    {
        $this->authorize('view', $user);

        return new UserResource($user);
    }

    /**
     * @param \App\Http\Requests\UserUpdateRequest $request
     * @param \App\Models\User $user
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $user)
    {

        dd($user);
    $validatedData = $request->validate([
        'photo' => 'nullable|image|max:2048',
    ]);
    $part = Auth::user()->id;
  
    if ($request->hasFile('photo')) {
        $file = $request->file('photo');
        $path = str::random(20).".".$request->logo->extension();
        $path = $request->file('photo')->storeAs('photo', $path,'public');
        $photopath =  env('APP_URL') . '/storage/' . $path;
    }

     User::where('id', $part)
            ->update([
           'profile_photo_path' => $photopath, 
        ]);

        return new UserResource($user);
    }

   public function changePassword(Request $request)
{
    try {
        $request->validate([
            'currentPassword' => 'required',
            'newPassword' => 'required|min:8|same:confirmPassword',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->currentPassword, $user->password)) {
            return response()->json(['message' => 'Mot de passe actuel incorrect.'], 400);
        }
        
        $user->password = Hash::make($request->newPassword);
        $user->save();

        return response()->json(['message' => 'Mot de passe changé avec succès.']);
    } catch (ValidationException $e) {
        // Gérer les erreurs de validation
    }
}

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\User $user
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, User $user)
    {
        $this->authorize('delete', $user);

        $user->delete();

        return response()->noContent();
    }
}

