<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;
use App\Services\AuditLogger;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->paginate(10);
        return view('owner.testimonials.index', compact('testimonials'));
    }

    public function toggleApprove($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->is_approved = !$testimonial->is_approved;
        $testimonial->save();

        $status = $testimonial->is_approved ? 'approved' : 'pending approval';

        AuditLogger::log(
            'testimonial_updated',
            'Testimonials',
            "Testimonial by {$testimonial->client_name} set to {$status}.",
            request()->user(),
            request()
        );

        return redirect()->back()->with('success', "Testimonial is now {$status}.");
    }

    public function destroy($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $clientName = $testimonial->client_name;
        $testimonial->delete();

        AuditLogger::log(
            'testimonial_deleted',
            'Testimonials',
            "Deleted testimonial by {$clientName}.",
            request()->user(),
            request()
        );

        return redirect()->back()->with('success', 'Testimonial has been successfully deleted.');
    }
}
