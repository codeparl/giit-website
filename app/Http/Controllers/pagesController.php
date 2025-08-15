<?php

namespace App\Http\Controllers;

use App\custom\website\Application;
use App\Models\Alumnus;
use App\Models\AppForm;
use App\Models\Course;
use App\Models\Department;
use App\Models\EventItem;
use App\Models\Gallery;
use App\Models\NewsItem;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\custom\services\ContactFormService;
use App\custom\services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class pagesController extends Controller
{


    public function  home()
    {
        return view('pages.home');
    }

    public function subscribe()
    {

        if (request()->method() == 'POST' && request()->ajax()) {

            $response = (new SubscriptionService)->subscribe(request()->all());

            if ($response['success']) {
                return back()->with('success', $response['message']);
            } else {
                return back()->withErrors($response['errors'])->withInput();
            }
        }
    }
    public function contact()
    {

        if (request()->method() == 'POST') {
            (new ContactFormService)->handle(request()->all());
            return response()->json(['message' => 'message sent successfully',]);
        }
    }

    public function search()
    {
        $query = request()->input('q');

        // If no search term, redirect back
        if (!$query) {
            return redirect()->back()->with('error', 'Please enter a search term.');
        }

        // Search courses by name or description
        $courses = Course::where('title', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->get();

        return view('pages.results', [
            'courses' => $courses,
            'searchTerm' => $query
        ]);
    }

    public function  page($page = '')
    {

        $routeName = Str::afterLast(request()->route()->getName(), '.');
        $page  =  Page::where('name', $routeName)->first();

        if ($page) {
            return view('pages.render', ['page' => $page]);
        }


        $view  = 'pages.' . basename(request()->path());
        if (View::exists($view))
            return view($view);

        return view('pages.page');
    }

    public function gallery()
    {

        $galleries  =  Gallery::latest()->get();
        if ($galleries->count() == 0) {
            return view('pages.gallery')->with('galleryItems', []);
        }

        $galleryItems = $galleries->map(function ($item) {
            $imageUrl = $item['url'];

            // Generate responsive and thumbnail sizes
            $baseUrl = $imageUrl;
            $responsive = $baseUrl . '?w=480 480, ' . $baseUrl . '?w=800 800';
            $thumb = $baseUrl . '?w=240';

            return  (object) [
                'src' => $imageUrl,
                'responsive' => $responsive,
                'caption' => $item['caption'] ?? 'Gallery Image',
                'category' => $item['category'] ?? 'gallery',
                'thumb' => $thumb,
                'subHtml' => '<div class="lightGallery-captions">
                            <h4>' . e($item['caption'] ?? 'Gallery Image') . '</h4>
                            <p>' . e(\Carbon\Carbon::parse($item['uploaded_at'])->format('F j, Y')) . '</p>
                          </div>'
            ];
        });


        return view('pages.gallery')->with('gallery', $galleryItems);
    }

    public function news($title = null)
    {
        if (request()->has('id')) {
            return view('pages.news', ['newsItem' => NewsItem::find(request()->id)]);
        }
        return view('pages.news', ['newsItems' => NewsItem::latest()->limit(6)->get()]);
    }

    public function events()
    {
        return view('pages.events', ['events' => EventItem::orderBy('start', 'desc')->paginate(10)]);
    }

    public function fees()
    {
        return view('pages.fees-structure', ['pdfPath' => url('js/pdf/web/viewer.html?file=' . asset('assets/pdf/fees.pdf'))]);
    }

    public function products()
    {
        return view('pages.products', ['products' => Product::get()]);
    }

    public function alumni($id = null)
    {

        if ($id)
            return view('pages.alumnus')->with('alumnus', Alumnus::find(request()->id));

        return view('pages.alumni')->with('alumni', Alumnus::paginate(10));
    }

    public function admissions($id = null)
    {

        return view('pages.admissions');
    }

    public function posts($id = null)
    {

        if ($id)
            return view('pages.posts')->with('post', Post::find(request()->id));

        return view('pages.posts')->with('posts', Post::orderBy('updated_at', 'desc')->paginate(10));
    }


    public function courses($id = null)
    {
        if ($id) {
            $course  = Course::find(request()->id);
            $relatedCourses = Course::where('department_id', $course->department_id)
                ->where('id', '!=', $course->id) // Exclude current course
                ->where('is_active', true)
                ->inRandomOrder()
                ->limit(3)
                ->get();
            return view('pages.courses')
                ->with('course', $course)->with('relatedCourses', $relatedCourses);
        }

        return view('pages.courses')
            ->with(
                'courses',
                Course::where('menu_group', 'NOT LIKE', '%short%')
                    ->orderBy('updated_at', 'desc')
                    ->paginate(10)
            );
    }

    public function short_courses($id = null)
    {
        if ($id) {
            $course  = Course::find(request()->id);
            $relatedCourses = Course::where('department_id', $course->department_id)
                ->where('id', '!=', $course->id) // Exclude current course
                ->where('is_active', true)
                ->inRandomOrder()
                ->limit(3)
                ->get();
            return view('pages.courses')
                ->with('course', $course)->with('relatedCourses', $relatedCourses);
        }

        return view('pages.courses')
            ->with('courses', Course::where('menu_group', 'NOT LIKE', '%career%')
                ->orderBy('updated_at', 'desc')
                ->paginate(10));
    }



    public function departments($title = null)
    {

        if (request()->has('id'))
            return view('pages.departments')->with('department', Department::find(request()->id));

        return view('pages.departments')
            ->with('departments', Department::paginate(10));
    }

    public function application()
    {

        if (request()->method() == 'POST') {

            $data =   (new Application(request()))->handle(request());
            return response()->json(['message' => '', 'form' => $data]);
        }
        return view('pages.application-form');
    }

    public function programs()
    {
        return view('pages.academic-programs');
    }
}
