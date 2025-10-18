<?php

namespace App\Http\Controllers;

use App\Models\Career;
use Illuminate\Http\Request;
use Validator;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

class AdminCareerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Career::query();

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('created_at', [
                $request->from_date . ' 00:00:00',
                $request->to_date . ' 23:59:59'
            ]);
        }

        $careeres = $query->orderBy('id', 'DESC')->get();

        return view('admin.careers.index', compact('careeres'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.contact.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required',
            'contact' => 'required',
            'subject' => 'required',
            'message' => 'required',
        ]);

        if ($validator->fails()) {
            return Redirect::back()->withInput($request->all())->withErrors($validator);
        }

        Career::create($request->all());

        return redirect('admin/contact')->with('success', "Add Record Successfully");
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $contact = Career::findOrFail($id);
        return view('admin.contact.edit', compact('contact'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required',
            'contact' => 'required',
            'subject' => 'required',
            'message' => 'required',
        ]);

        if ($validator->fails()) {
            return Redirect::back()->withInput($request->all())->withErrors($validator);
        }

        $contact = Career::findOrFail($id);

        $input = $request->all();

        $contact->update($input);
        return redirect('admin/contact')->with('success', "Update Record Successfully");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $contact = Career::findOrFail($id);

        if ($contact->file == '/career/') {
        } else {
            if (file_exists(public_path() . $contact->file)) {
                unlink(public_path() . $contact->file);
            }
        }

        $contact->delete();

        return Redirect::back()->with('success', "Delete Record Successfully");
    }

    public function statusUpdate(Request $request)
    {
        $contact = Career::find($request->id);

        if ($contact) {
            $contact->is_show = !$contact->is_show; // Toggle the status
            $contact->save();

            return response()->json([
                'success' => true,
                'status' => $contact->is_show ? 'Read' : 'Unread'
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Id not found!']);
    }

    public function bulkDelete(Request $request)
    {
        $ids = explode(',', $request->ids);

        $careers = Career::whereIn('id', $ids)->get();

        foreach ($careers as $career) {
            if (!empty($career->file)) {

                $filePath = public_path($career->file);
                if (file_exists($filePath)) {
                    @unlink($filePath);
                }
            }
        }

        Career::whereIn('id', $ids)->delete();

        return redirect()->back()->with('success', 'Selected records deleted successfully.');
    }
}
