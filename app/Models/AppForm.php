<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class AppForm extends Model
{
    use HasFactory, Notifiable;
    protected  $guarded = ['fullname'];
    protected  $casts = ['date_of_birth'=>'datetime'];

  /**
     * Format a filename as surname_othernames_originalname.ext
     */
public function formatted($field, $extension = null)
{
    // Allowed file fields
    $allowedFields = [
        'passport_photo',
        'id_proof',
        'uce',
        'uace',
        'transcript',
    ];

    if (!in_array($field, $allowedFields)) {
        return null; // Invalid field
    }

    // Build base name
    $surname = preg_replace('/\s+/', '_', trim($this->surname));
    $otherNames = preg_replace('/\s+/', '_', trim($this->given_name . ' ' . $this->other_names));

    // If no extension is passed, try to detect it from the stored file path
    if (!$extension && $this->{$field}) {
        $extension = pathinfo($this->{$field}, PATHINFO_EXTENSION);
    }

    // Default extension if none found
    if (!$extension) {
        $extension = 'file';
    }

    return strtolower($surname . '_' . $otherNames . '_' . $field . '.' . $extension);
}

public function getFullnameAttribute(){
 return $this->surname . ' ' . $this->given_name.' '.$this->other_names;
}


protected static function boot(){
parent::boot();

//define events
static::deleting(function($form){
$files = [
        'passport_photo',
        'id_proof',
        'uce',
        'uace',
        'transcript',
    ];

    //delete all associated files
    foreach ($files as $file) {
        if ($form->{$file}) {
            Storage::disk('assets')->delete($form->{$file});
        }
    }

});

}

}
