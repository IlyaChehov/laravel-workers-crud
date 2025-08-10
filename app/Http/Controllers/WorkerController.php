<?php

namespace App\Http\Controllers;

use App\Http\Filters\WorkerFilter;
use App\Http\Requests\Worker\QueryWorkerRequest;
use App\Http\Requests\Worker\StoreWorkerRequest;
use App\Http\Requests\Worker\UpdateWorkerRequest;
use App\Models\Worker;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WorkerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(QueryWorkerRequest $request): View
    {
        $data = $request->validated();
        $workersQuery = Worker::query();
        $filter = new WorkerFilter($data);

        $filter->applyFilter($workersQuery);

        $workers = $workersQuery->paginate(10);

        return view('worker.index', compact('workers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('worker.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWorkerRequest $request): RedirectResponse
    {
        $dataWorker = $request->validated();
        $dataWorker['is_married'] = isset($dataWorker['is_married']);
        Worker::create($dataWorker);
        return redirect()->route('workers.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Worker $worker): View
    {
        return view('worker.show', compact('worker'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Worker $worker): View
    {
        return view('worker.edit', compact('worker'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateWorkerRequest $request, Worker $worker): RedirectResponse
    {
        $dataWorker = $request->validated();
        $dataWorker['is_married'] = isset($dataWorker['is_married']);
        $worker->update($dataWorker);
        return redirect()->route('workers.show', $worker);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Worker $worker): RedirectResponse
    {
        $worker->delete();
        return redirect()->route('workers.index');
    }
}
