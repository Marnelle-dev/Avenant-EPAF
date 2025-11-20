<?php

namespace App\Http\Controllers\Api;

use App\Models\Email;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\EmailResource;
use App\Http\Resources\EmailCollection;
use App\Http\Requests\EmailStoreRequest;
use App\Http\Requests\EmailUpdateRequest;

class EmailController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('view-any', Email::class);

        $search = $request->get('search', '');

        $emails = Email::search($search)
            ->latest()
            ->paginate();

        return new EmailCollection($emails);
    }

    /**
     * @param \App\Http\Requests\EmailStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(EmailStoreRequest $request)
    {
        $this->authorize('create', Email::class);

        $validated = $request->validated();

        $email = Email::create($validated);

        return new EmailResource($email);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Email $email
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Email $email)
    {
        $this->authorize('view', $email);

        return new EmailResource($email);
    }

    /**
     * @param \App\Http\Requests\EmailUpdateRequest $request
     * @param \App\Models\Email $email
     * @return \Illuminate\Http\Response
     */
    public function update(EmailUpdateRequest $request, Email $email)
    {
        $this->authorize('update', $email);

        $validated = $request->validated();

        $email->update($validated);

        return new EmailResource($email);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Email $email
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Email $email)
    {
        $this->authorize('delete', $email);

        $email->delete();

        return response()->noContent();
    }
}
