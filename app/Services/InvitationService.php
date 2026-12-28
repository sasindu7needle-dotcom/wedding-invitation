<?php

namespace App\Services;

use App\Enums\GuestSide;
use App\Models\Invitee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class InvitationService
{
    public function __construct(private WhatsAppMessage $whatsApp) {}

    public function token(): string
    {
        do {
            $token = Str::random(48);
        } while (Invitee::where('token', $token)->exists());

        return $token;
    }

    public function create(array $data): Invitee
    {
        $invitee = new Invitee($data);
        $invitee->token = $this->token();
        $invitee->save();

        return $invitee;
    }

    /**
     * Wedding details for the invitation, with the couple and their contacts ordered so the guest's
     * own side comes first. Guests without a side see the bride first.
     *
     * @return array<string, mixed>
     */
    public function wedding(?GuestSide $side = null): array
    {
        $wedding = config('wedding');

        $wedding['couple'] = array_map(fn (GuestSide $person) => [
            'role' => $person->value,
            'name' => $wedding[$person->value],
            'full_name' => $wedding[$person->value.'_full_name'],
            'parents_title' => $wedding[$person->value.'_parents_title'],
        ], GuestSide::coupleOrder($side));
        $wedding['contacts'] = collect($wedding['contacts'])
            ->sortBy(fn (array $contact) => $contact['name'] === $wedding['couple'][0]['name'] ? 0 : 1)
            ->values()
            ->all();

        return $wedding;
    }

    public function trackVisit(Invitee $invitee, Request $request): void
    {
        // Short-lived session hash; no IP addresses retained. Atomic cache add prevents races.
        $key = 'invitation-visit:'.hash_hmac('sha256', $invitee->token.$request->session()->getId(), config('app.key'));
        if (Cache::add($key, true, now()->addMinutes(30))) {
            $invitee->increment('visit_count', 1, ['visited_at' => now()]);
        }
    }

    public function present(Invitee $invitee): array
    {
        $data = $invitee->only(['name', 'email', 'phone', 'seats', 'table_number', 'attending', 'rsvp_message', 'token', 'is_active', 'visit_count']);
        $data += ['side' => $invitee->side?->value, 'status' => $invitee->status, 'visited_at' => $invitee->visited_at?->toIso8601String(), 'responded_at' => $invitee->responded_at?->toIso8601String(), 'created_at' => $invitee->created_at->toIso8601String(), 'url' => route('invitation.show', $invitee->token), 'whatsapp_url' => $this->whatsApp->url($invitee)];
        foreach (['edit', 'show', 'update', 'toggle', 'regenerate'] as $action) {
            $data[$action.'_url'] = route('admin.invitees.'.$action, $invitee);
        }

        return $data;
    }
}
