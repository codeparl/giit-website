<?php

namespace App\custom\website;

use App\custom\interfaces\ModelManager;
use App\custom\Traits\PostManagerActions;
use App\Models\AppForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;

class Application extends ModelManager
{
    use PostManagerActions;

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
            'study_program' => 'required|string',
            'passport_photo' => "$requiredFile|image",

            'surname' => 'required|string',
            'given_name' => 'required|string',
            'other_names' => 'nullable|string',
            'gender' => 'required|in:Male,Female',
            'date_of_birth' => 'required|date',
            'id_proof' => $requiredFile,
            'residence' => 'required|string',
            'district' => 'required|string',
            'nationality' => 'required|string',
            'email' => 'nullable|email',
            'phone' => 'required|string',

            'first_choice' => 'nullable|string',
            'second_choice' => 'nullable|string',
            'session_of_study' => 'nullable nn|string',

            'uce' => $requiredFile,
            'uace' => 'nullable|file',
            'former_school' => 'nullable|string',
            'transcript' => $requiredFile,

            'guardians' => 'required|string',
            'guardian_residence' => 'required|string',
            'guardian_occupation' => 'required|string',
            'guardian_contact' => 'required|string',

            'hostel' => 'nullable|string',
            'how_did_you_hear' => 'nullable|string',
        ];
    }
}


