<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class AgencyController extends Controller {
    /**
     * Display a listing of the agency.
     *
     * @param Request $request
     */
    public function index(Request $request) {
        if ($request->ajax()) {
            $data = Agency::latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($data) {
                    $url = asset($data->avatar);
                    return '<img src="' . $url . '" alt="Image" width="50px" height="50px">';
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
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="' . route('agency.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary fs-14 text-white edit-icn" title="Edit">
                                    <i class="fe fe-edit"></i>
                                </a>

                                <a href="#" type="button" onclick="showDeleteConfirm(' . $data->id . ')" class="btn btn-danger fs-14 text-white delete-icn" title="Delete">
                                    <i class="fe fe-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['image', 'status', 'action'])
                ->make(true);
        }
        return view('backend.layouts.agency.index');
    }

    /**
     * Show the form for creating a new agency.
     *
     * @return View
     */
    public function create() {
        return view('backend.layouts.agency.create');
    }

    /**
     * Store a newly created agency in storage.
     *
     * @param Request $request
     */
    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'name'                  => 'required|string|max:255',
            'user_name'             => 'required|string|max:255|unique:users,user_name',
            'email'                 => 'required|string|email|max:255|unique:users,email',
            'password'              => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required|string|min:8|same:password',
            'role'                  => 'required|string|in:agency',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $agency            = new Agency();
            $agency->name      = $request->name;
            $agency->user_name = $request->user_name;
            $agency->email     = $request->email;
            $agency->password  = bcrypt($request->password);
            $agency->role      = $request->role;
            $agency->status    = 'active';
            $agency->save();

            $user            = new User();
            $user->name      = $request->name;
            $user->user_name = $request->user_name;
            $user->email     = $request->email;
            $user->password  = bcrypt($request->password);
            $user->role      = $request->role;
            $agency->status  = 'active';
            $user->save();

            return redirect()->route('agency.index')->with('t-success', 'Created successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', 'Failed to create');
        }
    }

    /**
     * Show the form for editing the specified agency.
     *
     * @param int $id
     * @return View
     */
    public function edit($id) {
        $agency = Agency::findOrFail($id);
        return view('backend.layouts.agency.edit', compact('agency'));
    }

    /**
     * Update the specified agency in storage.
     *
     * @param Request $request
     * @param int $id
     */
    public function update(Request $request, $id) {
        $validator = Validator::make($request->all(), [
            'name'                  => 'nullable|string|max:255',
            'user_name'             => 'nullable|string|max:255',
            'email'                 => 'nullable|string|email',
            'password'              => 'nullable|string|min:8|confirmed',
            'password_confirmation' => 'nullable|string|min:8|same:password',
            'role'                  => 'nullable|string|in:agency',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $agency = Agency::findOrFail($id);
            $user   = User::where('email', $agency->email)->firstOrFail();

            $agency->name      = $request->name;
            $agency->user_name = $request->user_name;
            $agency->email     = $request->email;
            if ($request->password) {
                $agency->password = bcrypt($request->password);
            }
            $agency->role = $request->role;

            $user->name      = $request->name;
            $user->user_name = $request->user_name;
            $user->email     = $request->email;
            if ($request->password) {
                $user->password = bcrypt($request->password);
            }
            $user->role = $request->role;

            $agency->save();
            $user->save();

            return redirect()->route('agency.index')->with('t-success', 'Update successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', 'Failed to update');
        }
    }

    /**
     * Update the specified agency status in storage.
     *
     * @param Request $request
     * @param int $id
     */
    public function status(Request $request, int $id) {
        $agency = Agency::findOrFail($id);
        $user   = User::where('email', $agency->email)->firstOrFail();

        $newStatus      = $request->input('status');
        $agency->status = $newStatus;
        $user->status   = $newStatus;

        $agency->save();
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully.',
            'data'    => $agency,
        ]);
    }

    /**
     * Remove the specified agency from storage.
     *
     * @param int $id
     */
    public function destroy(int $id) {
        $agency = Agency::findOrFail($id);
        $user   = User::where('email', $agency->email)->firstOrFail();

        $agency->delete();
        $user->delete();

        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }
}
