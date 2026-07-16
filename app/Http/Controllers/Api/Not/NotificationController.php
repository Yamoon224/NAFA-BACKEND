<?php

namespace App\Http\Controllers\Api\Not;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationInterneResource;
use App\Models\NotificationInterne;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class NotificationController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $notifications = NotificationInterne::where('user_id', $request->user()->id)
            ->when($request->boolean('non_lues'), fn ($q) => $q->whereNull('lu_le'))
            ->orderByDesc('created_at')
            ->paginate($request->query('par_page', 25));

        return NotificationInterneResource::collection($notifications);
    }

    public function marquerLu(Request $request, NotificationInterne $notification): NotificationInterneResource
    {
        abort_unless($notification->user_id === $request->user()->id, 403);

        $notification->update(['lu_le' => now()]);

        return new NotificationInterneResource($notification);
    }

    public function marquerToutLu(Request $request): JsonResponse
    {
        NotificationInterne::where('user_id', $request->user()->id)
            ->whereNull('lu_le')
            ->update(['lu_le' => now()]);

        return response()->json(['message' => 'Notifications marquées comme lues.']);
    }
}
