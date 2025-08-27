<?php

namespace App\custom\website;

use App\custom\interfaces\ModelManager;
use App\custom\Traits\PostManagerActions;
use App\Mail\AppMail;
use App\Models\AppForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class Application extends ModelManager
{
    use PostManagerActions;


       public  function __construct(Request $request)
    {
        $this->request =  $request;
        $this->model =  new AppForm();












    }
    /**
     * Validate and save application form data.
     *
     * @param Request $request
     * @param AppForm|null $existingForm
     * @return AppForm
     * @throws ValidationException
     */
    public function handle(Request $request,   $existingForm=null): AppForm
    {
        $data = $request->all();

        $validator = \Validator::make($data, $this->rules($existingForm));

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $fileFields = [
            'passport_photo',
            'id_proof',
            'uce',
            'uace',
            'transcript',
        ];

        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                // Delete old file if updating
                if ($existingForm && $existingForm->{$field}) {
                    File::delete(storage_path('app/public/' . $existingForm->{$field}));
                }

                // Store new file using helper
                $data[$field] = storeImage($request, $field, true, 'assets/application');
            }
        }

        return $existingForm
            ? tap($existingForm)->update($data)
            : AppForm::create($data);
    }

    /**
     * Validation rules based on context (create or update).
     */
    protected function rules(?AppForm $existingForm = null): array
    {
        $requiredFile = $existingForm ? 'sometimes|file' : 'required|file';

       return [
    'study_program'   => 'required|string|max:150',

    'passport_photo'  => "$requiredFile|image|mimes:jpg,jpeg,png|max:2048", // 2MB

    'surname'         => 'required|string|max:100',
    'given_name'      => 'required|string|max:100',
    'other_names'     => 'nullable|string|max:150',

    'gender'          => 'required|in:Male,Female',

    'date_of_birth'   => 'required|date|before:today',

    'id_proof'        => "$requiredFile|file|mimes:pdf,jpg,jpeg,png|max:5120", // 5MB

    'residence'       => 'required|string|max:255',
    'district'        => 'required|string|max:100',
    'nationality'     => 'required|string|max:100',

    'email'           => 'nullable|email|max:150',
    'phone'           => 'required|string|max:20',

    'first_choice'    => 'nullable|string|max:150',
    'second_choice'   => 'nullable|string|max:150',
    'session_of_study'=> 'nullable|string|max:100',

    'uce'             => "$requiredFile|file|mimes:pdf,jpg,jpeg,png|max:5120", // 5MB
    'uace'            => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',      // 5MB

    'former_school'   => 'nullable|string|max:255',

    'transcript'      => "$requiredFile|file|mimes:pdf,jpg,jpeg,png|max:5120", // 5MB

    'guardians'           => 'required|string|max:150',
    'guardian_residence'  => 'required|string|max:255',
    'guardian_occupation' => 'required|string|max:100',
    'guardian_contact'    => 'required|string|max:20',

    'hostel'          => 'nullable|string|max:150',
    'how_did_you_hear'=> 'nullable|string|max:150',
];

    }

    public function runView()
    {
             $view  =  view(
            'dashboard.website.templates.view-app-form',
            ['application' => AppForm::find(request()->id)]
        )->render();
        return response()->json(['view' => $view]);
    }

     public function runList()
    {
                $view  =  view(
            'dashboard.website.templates.all-forms',
            ['applications' => AppForm::paginate(10)]
        )->render();
        return response()->json(['view' => $view]);

    }

public function runDownload()
{
    $relativePath =  request()->file; // relative to storage disk
    $absolutePath = storage_path('app/public/' . $relativePath);

    // Validate the file exists in storage
    if (!Storage::disk('assets')->exists($relativePath)) {
        abort(404, 'File not found: ' . $relativePath);
    }

    // Get the original filename
    $originalName = request()->name;

    // Set appropriate headers for download
    $headers = [
        'Content-Type'      => Storage::mimeType($relativePath),
        'Content-Disposition' => "attachment; filename=\"{$originalName}\"",
        'Content-Length'    => Storage::disk('assets')->size($relativePath),
    ];

    // Return the file as download response
    return response()->download($absolutePath, $originalName, $headers);

}


    public function runDelete()
    {

        $form  =  AppForm::find(request()->id);
        if ($form)
            $form->delete();

        return response()->json(['message' => ' deleted']);
    }


    public function runSendmail()
    {

         $form =  AppForm::find(request()->id);
          $validator = Validator::make(
        ['email' => $form->email],
        ['email' => 'required|email:dns']
    );

    if ($validator->fails()) {
        return response()->json([
            'error' => 'Invalid email address. Email not sent.'
        ], 422);
    }


       $data  = [
        'name'=>$form->fullname,
        'course'=>$form->first_choice
       ];

       Mail::to($form->email)->send(new AppMail($data));

          return response()->json([
        'message' => 'Confirmation email sent successfully.'
    ]);
    }

}


