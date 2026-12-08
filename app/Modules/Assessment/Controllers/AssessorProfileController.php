<?php

namespace App\Modules\Assessment\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Assessment\Models\AssessorProfile;
use App\Modules\Assessment\Requests\SaveAssessorProfileRequest;
use App\Modules\UserManagement\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AssessorProfileController extends Controller
{
    public function edit(): View
    {
        $user = auth()->user();
        if (! $user->hasRole(User::ROLE_ASSESSOR)) {
            abort(403);
        }

        $profile = AssessorProfile::firstOrNew(['user_id' => $user->id], [
            'full_name_with_titles' => $user->name,
            'nip_nidn' => $user->nip_nim ?? '',
            'phone' => $user->phone ?? '',
            'university_name' => 'Universitas Trunojoyo Madura',
            'university_address' => 'Jalan Raya Telang Po Box 2 Kamal, Bangkalan.',
        ]);

        return view('assessment::assessor.profile', [
            'profile' => $profile,
            'user' => $user,
        ]);
    }

    public function update(SaveAssessorProfileRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['photo']);
        $existing = AssessorProfile::where('user_id', auth()->id())->first();
        if ($request->hasFile('photo')) {
            if ($existing?->photo_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($existing->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('rpl/assessor-photos', 'public');
        }

        AssessorProfile::updateOrCreate(
            ['user_id' => auth()->id()],
            $data
        );

        return redirect()->route('assessor.applications.index')
            ->with('success', 'Biodata Asesor (F04) berhasil disimpan. Anda sekarang dapat menilai mahasiswa.');
    }
}
