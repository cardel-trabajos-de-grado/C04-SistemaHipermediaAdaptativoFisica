<?php namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\User;
use App\Student;
use App\Http\Requests\CreateUserRequest;
use Auth;



class UsersController extends Controller {

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		return view('index');
	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return Response
	 */
	public function create()
	{
		return view('usuario.create');
	}

	/**
	 * Store a newly created resource in storage.
	 *
	 * @return Response
	 */
	public function store(CreateUserRequest $request){	
		$user = new User($request->all());
		$user->password = bcrypt($request->password);
		$email =$request->email;
		$password=$request->password;
		$user->save();

		$student = new Student;
		$student->user_id = $request->id;
		$student->type = 'Estudiante';
		$user->student()->save($student);

		Auth::attempt(['email' => $email, 'password' => $password]);
			$returnHTML = view('student.inicio')->with('user', $user);
			return response()->json(array('success' => true, 'url' => 'student/user', 'html'=>$returnHTML));
		
		//$returnHTML = view('admin.registro',['user'=> $user])->render();// or method that you prefere to return data + RENDER is the key here
        //return response()->json(array('success' => true, 'html'=>$returnHTML) );
	}


	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function show()
	{
		
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
    
//colocar el Sid
	public function edit()
	{
		
	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function update()
	{
        
        
        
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
