<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\PropertyType;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class PropertyTypeController extends Controller {
    /**
     * Display a listing of the property type.
     *
     * @param Request $request
     */
    public function index(Request $request) {
        if ($request->ajax()) {
            $data = PropertyType::latest();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('status', function ($data) {
                    $backgroundColor  = $data->status == "active" ? '#4CAF50' : '#ccc';
                    $darkModeStyles   = "background-color: #444;";
                    $sliderTranslateX = $data->status == "active" ? '26px' : '2px';
                    $sliderStyles     = "position: absolute; top: 2px; left: 2px; width: 20px; height: 20px; background-color: white; border-radius: 50%; transition: transform 0.3s ease; transform: translateX($sliderTranslateX);";

                    $status = '<div class="form-check form-switch" style="margin-left:40px; position: relative; width: 50px; height: 24px; background-color: ' . $backgroundColor . '; border-radius: 12px; transition: background-color 0.3s ease; cursor: pointer;">';
                    $status .= '<input onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" class="form-check-input" id="customSwitch' . $data->id . '" getAreaid="' . $data->id . '" name="status" style="position: absolute; width: 100%; height: 100%; opacity: 0; z-index: 2; cursor: pointer;">';
                    $status .= '<span style="' . $sliderStyles . '"></span>';
                    $status .= '<label for="customSwitch' . $data->id . '" class="form-check-label" style="margin-left: 10px;"></label>';
                    $status .= '</div>';

                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">


                                <a href="#" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editModal" onclick="editPropertyType(' . $data->id . ')">
                                    <i class="fe fe-edit"></i>
                                </a>

                                <a href="#" type="button" onclick="showDeleteConfirm(' . $data->id . ')" class="btn btn-danger fs-14 text-white delete-icn" title="Delete">
                                    <i class="fe fe-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }
        return view('backend.layouts.property-type.index');
    }

    /**
     * Store a newly created property type in storage.
     *
     * @param Request $request
     */
    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $propertyType       = new PropertyType();
        $propertyType->name = $validated['name'];
        $propertyType->save();

        return response()->json(['success' => true, 'message' => 'Property type created successfully']);
    }

    /**
     * Show the form for editing the specified property type.
     *
     * @param int $id
     */
    public function edit($id) {
        $propertyType = PropertyType::find($id);
        if ($propertyType) {
            return response()->json(['success' => true, 'data' => $propertyType]);
        } else {
            return response()->json(['success' => false, 'message' => 'Property type not found']);
        }
    }

    /**
     * Update the specified property type in storage.
     *
     * @param Request $request
     * @param int $id
     */
    public function update(Request $request, $id) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $propertyType = PropertyType::find($id);
        if ($propertyType) {
            $propertyType->name = $validated['name'];
            $propertyType->save();

            return response()->json(['success' => true, 'message' => 'Property type updated successfully']);
        } else {
            return response()->json(['success' => false, 'message' => 'Property type not found']);
        }
    }

    /**
     * Remove the specified property type from storage.
     *
     * @param int $id
     */
    public function destroy($id) {
        $propertyType = PropertyType::find($id);
        if ($propertyType) {
            $propertyType->delete();
            return response()->json(['success' => true, 'message' => 'Property type deleted successfully']);
        } else {
            return response()->json(['success' => false, 'message' => 'Property type not found']);
        }
    }

    /**
     * Change the status of the specified property type.
     *
     * @param int $id
     */
    public function status(int $id) {
        $data = PropertyType::findOrFail($id);

        if ($data->status == 'active') {
            $data->status = 'inactive';
            $data->save();
            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data'    => $data,
            ]);
        } else {
            $data->status = 'active';
            $data->save();
            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data'    => $data,
            ]);
        }
    }
}
