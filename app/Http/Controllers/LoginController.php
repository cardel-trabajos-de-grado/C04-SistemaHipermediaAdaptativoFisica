<?php namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\User;
use App\Administrator;
use App\Student;
use App\Teacher;
use Illuminate\Http\Request;
use Auth;

class LoginController extends Controller {

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		//
	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return Response
	 */
	public function create()
	{
		//
	}

	/**
	 * Store a newly created resource in storage.
	 *
	 * @return Response
	 */
	public function store(Request $request){
		$email = $request->emailL;
		$password = $request->passwordL;

		if(Auth::attempt(['email' => $email, 'password' => $password])){
			$msg = array(
				'status' => 'success',
				'message' => 'Login Successful'
				);
			$user = User::where('email', $email)->first();
			$user_id = $user->id;
			$student = Student::where('user_id', $user_id)->count();
			$admin = Administrator::where('user_id', $user_id)->count();
			$teacher = Teacher::where('user_id', $user_id)->count();
			$url = "";
			if($admin>0){
				$returnHTML = view('admin.inicio');
				$url = 'admin/user';
			}
			else if($student>0){
				$returnHTML = view('student.inicio');
				$url = 'student/user';
			}
			else if($teacher>0){
				$returnHTML = view('teacher.inicio');
				$url = 'teacher/user';
			}
			return response()->json(array('response' => 'success', 'url' => $url, 'html'=>$returnHTML));
		}
		else{
			$msg = array(
				'response' => 'error',
				'message' => 'Login Fail',
				'email' => $email,
				'password' => $password
				);
			return response()->json($msg);
		}
		//return $request->all();
	}

	public function logout () {
    //logout user
    auth()->logout();
    // redirect to homepage
    return redirect('/');
}


	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function show($id)
	{
		//
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function edit($id)
	{
		//
	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function update($id)
	{
		//
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function destroy($id)
	{
		//
	}

}
