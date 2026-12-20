<?php namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\User;
use App\Admin;
use App\Teacher;
use App\Http\Requests\CreateUserRequest;
use Auth;



class AdminController extends Controller {

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		return view('admin.inicio');
	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return Response
	 */
	public function create()
	{
		return view('admin.registro');
	}

	/**
	 * Store a newly created resource in storage.
	 *
	 * @return Response
	 */
	public function store(CreateUserRequest $request)
	{
        $user = new User($request->all());
		$user->password = bcrypt($request->password);
		$email =$request->email;
		$password=$request->password;
		$user->save();

		$teacher = new Teacher;
		$teacher->user_id = $request->id;
		$teacher->type = 'Docente';
        //$teacher->administrator_id = $request->id;
		$user->teacher()->save($teacher);
        
        return redirect('/admin/user');

		//Auth::attempt(['email' => $email, 'password' => $password]);
		//	$returnHTML = view('admin.inicio')->with('user', $user);
			//return response()->json(array('success' => true, 'url' => 'teacher/user', 'html'=>$returnHTML));
		
		//$returnHTML = view('admin.registro',['user'=> $user])->render();// or method that you prefere to return data + RENDER is the key here
        //return response()->json(array('success' => true, 'html'=>$returnHTML) );
        
		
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
		public function edit(Request $id){
        
        $id = Auth::user()->id;
        $user = User::find($id);
    	return view('admin.adminEditar')->with('user', $user);

    }
	/**
	 * Update the specified resource in storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function update(Request $request, $id)
	{
        $user = User::find($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->save();
        return back()->with('status','Datos cargados correctamente');
       
        
        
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
