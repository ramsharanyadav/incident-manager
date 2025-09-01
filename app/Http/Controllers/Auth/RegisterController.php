<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/incidents';

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Handle registration request manually so we can control tab + errors.
     */
    public function register(Request $request)
    {
        $validator = $this->validator($request->all());

        if ($validator->fails()) {
            // Redirect back with errors, old input, and activeTab set to signup
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('activeTab', 'signup');
        }

        $user = $this->create($request->all());

        $this->guard()->login($user);

        return redirect($this->redirectPath());
    }

    /**
     * Validation rules for signup.
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'type'               => ['required', Rule::in('Individual','Enterprise','Government')],
            'first_name'         => ['required', 'string', 'max:255'],
            'last_name'          => ['nullable', 'string', 'max:255'],
            'email'              => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'address'            => ['required', 'string', 'max:255'],
            'pincode'            => ['required', 'string', 'max:10'],
            'city'               => ['required', 'string', 'max:255'],
            'state'              => ['required', 'string', 'max:255'],
            'country'            => ['required', 'string', 'max:255'],
            'isd_code'           => ['required', 'string', 'max:5'],
            'mobile_number'      => ['required', 'max:15'],
            'fax'                => ['nullable', 'max:15'],
            'phone'              => ['nullable', 'max:15'],
            'password'           => ['required', 'string', 'min:6', 'confirmed'],
        ]);
    }

    /**
     * Create a new user after valid registration.
     */
    protected function create(array $data)
    {
        return User::create([
            'type'          => $data['type'],
            'first_name'    => $data['first_name'],
            'last_name'     => $data['last_name'],
            'email'         => $data['email'],
            'address'       => $data['address'],
            'pincode'       => $data['pincode'],
            'city'          => $data['city'],
            'state'         => $data['state'],
            'country'       => $data['country'],
            'mobile_number' => $data['isd_code'].$data['mobile_number'],
            'fax'           => $data['fax'],
            'phone'         => $data['phone'] ?? null,
            'password'      => Hash::make($data['password']),
        ]);
    }
}
