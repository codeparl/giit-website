<?php

test('file exists and is not directory', function () {


    $path  =  fileExists(public_path('images/staff/Gideon.jpg'));

    expect($path)->toBeTrue();

});
