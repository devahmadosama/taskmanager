<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{

    public function index()
    {
        $tasks = Auth::user()->tasks; //get current user all tasks
        // $tasks = Task::all(); //get all tasks regardless of user
        return response()->json($tasks);
    }

    public function show($id)
    {
        $task = Task::findOrFail($id); //get task by id
        $user_id = Auth::user()->id;
        if ($user_id !== $task->user_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        } // Check if the authenticated user is the owner of the task
        return response()->json($task);
    }

    // StoreTaskRequest Filter the incoming request data and validate it before reaching here using the rules defined in StoreTaskRequest
    public function store(StoreTaskRequest $request)
    {

        // $task = new Task();
        // $user_id = Auth::user()->id;
        // $validatedData = $request->validated();
        // $validatedData['user_id'] = $user_id;
        // $task->fill($validatedData);
        // $task->save();
        // return response()->json($task, 201);


        $user_id = Auth::user()->id;
        $validatedData = $request->validated();
        $validatedData['user_id'] = $user_id;
        $task = Task::create($validatedData);
        return response()->json($task, 201);
    }

    public function update(UpdateTaskRequest $request, int $id)
    {


        $task = Task::find($id);
        $user_id = Auth::user()->id;
        if ($user_id !== $task->user_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        } // Check if the authenticated user is the owner of the task

        $validatedData = $request->validated(); // Get the validated data from the request
        $validatedData['user_id'] = $user_id; // Ensure the user_id remains unchanged
        $task->update($validatedData); // Update the task with the validated data

        return response()->json($task, 200);

        // $data = $request->only($validatedData, ['title', 'description', 'priority']);
        // $data = $request->only(['title', 'description', 'priority']);

        // $task->title = $request->title;
        // $task->description = $request->description;
        // $task->priority = $request->priority;
        // $task->save('');

    }

    public function destroy(int $id)
    {
        $task = Task::findOrFail($id);
        $user_id = Auth::user()->id;
        if ($user_id !== $task->user_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        } // Check if the authenticated user is the owner of the task
        $task->delete();
        return response()->json(null, 204);
    }


    public function getTaskUser(int $id)
    {
        $user_id = Auth::user()->id;
        if ($user_id !== Task::findOrFail($id)->user_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        } // Check if the authenticated user is the owner of the task
        $user = Task::findOrFail($id)->user;
        return response()->json($user);
    }


    public function assignCategories(Request $request, $id)
    {
        $user_id = Auth::user()->id;

        $task = Task::findOrFail($id);
        if ($user_id !== $task->user_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        } // Check if the authenticated user is the owner of the task

        $task->categories()->attach($request->category_id);
        return response()->json('Categories assigned successfully', 200);
    }

    public function getTaskCategories($id)
    {
        $user_id = Auth::user()->id;
        $task = Task::findOrFail($id);
        if ($user_id !== $task->user_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        } // Check if the authenticated user is the owner of the task
        $categories = $task->categories;
        return response()->json($categories);
    }

    public function assignTags(Request $request, $id)
    {
        $user_id = Auth::user()->id;
        $task = Task::findOrFail($id);
        if ($user_id !== $task->user_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        } // Check if the authenticated user is the owner of the task

        $task->tags()->attach($request->tag_id);
        return response()->json('Tags assigned successfully', 200);
    }

    public function getTaskTags($id)
    {

        $user_id = Auth::user()->id;
        $task = Task::findOrFail($id);
        if ($user_id !== $task->user_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        } // Check if the authenticated user is the owner of the task
        $tags = $task->tags;
        return response()->json($tags);
    }
}
