<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTestimonialRequest;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        $query = Testimonial::latest();

        if ($search = $request->get('search')) {
            $query->where('author_name', 'like', "%{$search}%");
        }

        if ($request->has('approved') && $request->get('approved') !== '') {
            $query->where('approved', $request->boolean('approved'));
        }

        if ($request->get('export') === 'csv') {
            return $this->exportCsv($query->get());
        }

        $testimonials = $query->get();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function bulk(Request $request)
    {
        $request->validate([
            'ids' => 'required|json',
            'action' => 'required|in:approve,delete',
        ]);

        $ids = json_decode($request->ids, true);

        if ($request->action === 'delete') {
            Testimonial::whereIn('id', $ids)->delete();
        } elseif ($request->action === 'approve') {
            Testimonial::whereIn('id', $ids)->update(['approved' => true]);
        }

        return redirect()->route('admin.testimonials.index')->with('success', 'Bulk action completed.');
    }

    protected function exportCsv($testimonials)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="testimonials-' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($testimonials) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Author', 'Content', 'Approved', 'Created']);

            foreach ($testimonials as $t) {
                fputcsv($file, [
                    $t->author_name,
                    strip_tags($t->content),
                    $t->approved ? 'Yes' : 'No',
                    $t->created_at->format('Y-m-d'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(StoreTestimonialRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['approved'] = $request->boolean('approved');
        Testimonial::create($data);
        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial created and pending approval.');
    }

    public function edit($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, $id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $data = $request->validate([
            'author_name' => 'required|string|max:255',
            'content'     => 'required|string',
            'approved'    => 'sometimes|boolean',
        ]);
        $data['approved'] = $request->boolean('approved');
        $testimonial->update($data);
        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial updated.');
    }

    public function destroy($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->delete();
        return back()->with('success', 'Testimonial removed.');
    }
}
