<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Throwable;

/** First-run installer for hosting without a terminal. Closes itself once an account exists. */
class SetupController extends Controller
{
    public function show()
    {
        $this->abortIfClosed();

        return view('admin.setup', ['problem' => $this->databaseProblem()]);
    }

    public function store(Request $request)
    {
        $this->abortIfClosed();

        if (! hash_equals((string) config('supra.setup_token'), (string) $request->input('token'))) {
            throw ValidationException::withMessages(['token' => 'The setup token does not match SETUP_TOKEN in the .env file.']);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        if ($problem = $this->databaseProblem()) {
            throw ValidationException::withMessages(['token' => $problem]);
        }

        Artisan::call('migrate', ['--force' => true, '--seed' => true]);
        User::create($data + ['role' => 'admin']);

        return redirect()->route('login')->with('status', 'Setup is complete. Log in with your new account.');
    }

    private function abortIfClosed(): void
    {
        abort_if(blank(config('supra.setup_token')), 404);

        try {
            $installed = Schema::hasTable('users') && User::exists();
        } catch (Throwable) {
            $installed = false; // Database not reachable yet: show the page so it can say so.
        }

        abort_if($installed, 404);
    }

    private function databaseProblem(): ?string
    {
        try {
            DB::connection()->getPdo();

            return null;
        } catch (Throwable $e) {
            report($e);

            return 'Cannot connect to the database. Check DB_DATABASE, DB_USERNAME and DB_PASSWORD in the .env file.';
        }
    }
}
