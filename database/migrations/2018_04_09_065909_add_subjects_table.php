<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSubjectsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('subjects', function(Blueprint $table)
		{
			$table->increments('id');
			$table->string('name');
			$table->string('objetive');
			$table->timestamps();
		});

		Schema::create('student_subject', function(Blueprint $table){
			$table->integer('student_id')->unsigned();
			$table->integer('subject_id')->unsigned();
			$table->integer('note');
			
			$table->foreign('student_id')->references('user_id')->on('students');
			$table->foreign('subject_id')->references('id')->on('subjects');

			$table->timestamps();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('subjects');
	}

}
