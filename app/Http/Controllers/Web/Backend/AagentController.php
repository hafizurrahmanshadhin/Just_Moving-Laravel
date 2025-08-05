<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class AagentController extends Controller {
    /**
     * Display a listing of the agent.
     *
     * @param Request $request
     */
    public function index(Request $request) {
        if ($request->ajax()) {
            $user = auth()->user();
            $data = $this->getAgentsData($user);

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('profilePicture', function ($data) {
                    $url = asset($data->avatar);
                    return '<img src="' . $url . '" alt="Profile Picture" width="50px" height="50px">';
                })
                ->addColumn('status', function ($data) {
                    $statusOptions  = ['active' => 'Approved', 'inactive' => 'Pending'];
                    $statusDropdown = '<select class="form-select" onchange="changeStatus(' . $data->id . ', this.value)">';
                    foreach ($statusOptions as $value => $label) {
                        $selected = $data->status == $value ? 'selected' : '';
                        $statusDropdown .= '<option value="' . $value . '" ' . $selected . '>' . $label . '</option>';
                    }
                    $statusDropdown .= '</select>';
                    return $statusDropdown;
                })
                ->rawColumns(['profilePicture', 'status'])
                ->make();
        }
        return view('backend.layouts.agent.index');
    }

    /**
     * Get agents data based on user role.
     *
     * @param User $user
     * @return mixed
     */
    private function getAgentsData($user) {
        if ($user->role === 'admin') {
            return $this->getAllAgents();
        } elseif ($user->role === 'agency') {
            $agency = $this->getAgencyByEmail($user->email);
            return $this->getAgentsByAgencyId($agency->id);
        }
        return collect();
    }

    /**
     * Get all agents.
     *
     * @return mixed
     */
    private function getAllAgents() {
        return User::with('agentInformation')
            ->where('role', 'agent')
            ->latest();
    }

    /**
     * Get agency by email.
     *
     * @param string $email
     * @return Agency
     */
    private function getAgencyByEmail(string $email): Agency {
        return Agency::where('email', $email)->firstOrFail();
    }

    /**
     * Get agents by agency id.
     *
     * @param int $agencyId
     * @return mixed
     */
    private function getAgentsByAgencyId(int $agencyId) {
        return User::with('agentInformation')
            ->where('role', 'agent')
            ->whereHas('agentInformation', function ($query) use ($agencyId) {
                $query->where('agency_id', $agencyId);
            })
            ->latest();
    }

    /**
     * Update agent status.
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function status(Request $request, int $id): JsonResponse {
        $agent = User::findOrFail($id);

        $newStatus     = $request->input('status');
        $agent->status = $newStatus;

        $agent->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully.',
            'data'    => $agent,
        ]);
    }
}
