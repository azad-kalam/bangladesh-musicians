<?php

// namespace App\Http\Controllers\Auth;

// use App\Admin;
// use App\Country;
// use App\Http\Controllers\Controller;
// use App\User;
// use Illuminate\Foundation\Auth\RegistersUsers;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Hash;
// use Illuminate\Support\Facades\Validator;
// use App\District;

// class RegisterController extends Controller
// {

//     use RegistersUsers;

//     public function redirectTo(){
//         return route('homepage');
//     }
//     public function __construct()
//     {
//         $this->middleware('guest');
//         $this->middleware('guest:admin');
//     }

//     protected function validator(array $data)
//     {
//         return Validator::make($data, [
//             'name' => ['required', 'string', 'max:191'],
//             'captcha_token' =>  [function($attribute, $value,$fail){
//                 if(!google_captcha_check($value)){
//                     $fail(__("google recaptcha verify failed"));
//                 }
//             }],
//             'username' => ['required', 'string', 'string', 'max:255', 'unique:users'],
//             'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
//             'password' => ['required', 'string', 'min:8', 'confirmed'],
//             'agree_terms' => ['required'],
//         ],[
//             'captcha_token.required' => __('google captcha is required'),
//             'name.required' => __('name is required'),
//             'name.max' => __('name is must be between 191 character'),
//             'username.required' => __('username is required'),
//             'username.max' => __('username is must be between 191 character'),
//             'username.unique' => __('username is already taken'),
//             'email.unique' => __('email is already taken'),
//             'email.required' => __('email is required'),
//             'password.required' => __('password is required'),
//             'password.confirmed' => __('both password does not matched'),
//             'agree_terms.required' => __('You must have to agree our terms and condition with privacy policies'),
//         ]);
//     }
//     protected function adminValidator(array $data)
//     {
//         return Validator::make($data, [
//             'name' => ['required', 'string', 'max:255'],
//             'username' => ['required', 'string', 'max:255', 'unique:admins'],
//             'email' => ['required', 'string', 'email', 'max:255', 'unique:admins'],
//             'password' => ['required', 'string', 'min:8', 'confirmed'],
//         ]);
//     }

//     protected function create(array $data)
//     {
//         $user = User::create([
//             'name' => $data['name'],
//             'email' => $data['email'],
//             'country_id' => $data['country_id'],
//             'city' => $data['city'],
//             'username' => $data['username'],
//             'password' => Hash::make($data['password']),
//         ]);

//         return $user;
//     }
//     protected function createAdmin(Request $request)
//     {
//         $this->adminValidator($request->all())->validate();
//          Admin::create([
//             'name' => $request['name'],
//             'username' => $request['username'],
//             'email' => $request['email'],
//             'password' => Hash::make($request['password']),
//         ]);


//         return redirect()->route('admin.home');
//     }

//     public function showAdminRegistrationForm()
//     {
//         return view('auth.admin.register');
//     }

//     public function showRegistrationForm()
//     {
//         $all_countries = Country::select('id','name')->get();
//         return view('frontend.user.register',compact('all_countries'));
//     }
// }




namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\User;
use App\District;
use App\Upazila;
use App\PaymentMethod;
use Illuminate\Http\Request;

class RegisterController extends Controller
{

    public function showRegistrationForm()
    {
        $all_districts = District::select('id', 'district_name')->get();
        return view('frontend.user.register', compact('all_districts'));
    }

    public function getUpazilas($district_id)
    {
        $upazilas = Upazila::where('district_id', $district_id)
            ->select('id', 'name')
            ->get();
        return response()->json($upazilas);
    }


    public function register(Request $request)
    {

        $request->validate([

            'full_name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'date_of_birth' => 'required',
            'mobile' => 'required|digits:11',
            'email' => 'required|email|unique:users,email',
            'birth_certificate' => 'nullable|image',
            'present_address' => 'nullable',
            'permanent_address' => 'nullable',
            'district_name' => 'required',
            'name' => 'required',
            'user_photo' => 'required|image',
            'nid_file' => 'nullable|image',
            'ref_mobile' => 'nullable|digits:11',
            'payment_method' => 'nullable',
            'payment_month' => 'nullable',
            'payment_number' => 'nullable|digits:11',
            'payment_amount' => 'nullable|numeric',
            'organization' => 'nullable',
            'instruments' => 'nullable|array',
            'instrument_other' => 'nullable|string|max:255',
            'password' => 'required|min:6|same:confirm_password',
            'confirm_password' => 'required|min:6',

        ]);



        $photoName = null;

        if ($request->hasFile('user_photo')) {

            $photoName = time() . '_photo.' . $request->user_photo->extension();

            $request->user_photo->move(public_path('uploads/users'), $photoName);

        }



        $nidName = null;

        if ($request->hasFile('nid_file')) {

            $nidName = time() . '_nid.' . $request->nid_file->extension();

            $request->nid_file->move(public_path('uploads/nid'), $nidName);

        }



        $instruments = null;

        if ($request->instruments) {

            $instruments = implode(',', $request->instruments);

        }



        User::create([

            'full_name' => $request->full_name,
            'father_name' => $request->father_name,
            'mother_name' => $request->mother_name,
            'date_of_birth' => $request->date_of_birth,
            'mobile' => $request->mobile,
            'ref_mobile' => $request->ref_mobile,
            'email' => $request->email,
            'birth_certificate' => $request->birth_certificate,
            'present_address' => $request->present_address,
            'permanent_address' => $request->permanent_address,
            'district_name' => $request->district_name,
            'name' => $request->name,
            'user_photo' => $photoName,
            'nid_file' => $nidName,
            'ref_name' => $request->ref_name,
            'payment_method' => $request->payment_method,
            'payment_month' => $request->payment_month,
            'payment_number' => $request->payment_number,
            'payment_amount' => $request->payment_amount,
            'organization' => $request->organization,
            'instruments' => $instruments,
            'instrument_other' => $request->instrument_other,
            'password' => Hash::make($request->password),

        ]);

        District::create([
            'district_name' => $request->district_name,
        ]);

        Upazila::create([
            'name' => $request->name,
        ]);

        PaymentMethod::create([
            'payment_method' => $request->payment_method,
            'payment_month' => $request->payment_month,
            'payment_number' => $request->payment_number,
            'payment_amount' => $request->payment_amount,
            'organization' => $request->organization,
        ]);

        return redirect()->back()->with('success', 'Registration Successful');
    }
}