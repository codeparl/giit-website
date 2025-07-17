<?php

use App\Http\Controllers\pagesController;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Symfony\Component\Process\Process;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;


function ordinalNum($number)
{
    $locale = 'en_US';
    $nf = new NumberFormatter($locale, NumberFormatter::ORDINAL);
    return  $nf->format($number);
}

function getDomain($withProtocal = false)
{
    if (app()->runningInConsole() == true)
        return env('APP_URL');

    $url = request()->getSchemeAndHttpHost();
    $prot = Str::before($url, '/');
    $domain =   Str::after($url, '/');

    return ($withProtocal ? $prot . '//' : '') . Str::before(Str::after($domain, '/'), '/');
}

function updateMenu($config, $func = 'top')
{
    if ($func == 'top') return updateTopLevelMenu($config);
    else if ($func == 'sub') return updateSubMenu($config);
}


function updateTopLevelMenu($config)
{
    $defaults = [
        'delete' => false,
        'name' => null,
        'route_base' => null,
        'action' => null,
        'id' => null,
        'old_name' => null,
        'name_prefix' => 'menu.',
        'url_suffix' => '',
        'slug_replace' => ['&' => 'and'],
        'menu_section' => 'primary' // 'primary' or 'top'
    ];

    $config = array_merge($defaults, $config);

    // Validate
    if ($config['delete'] && empty($config['old_name'])) {
        throw new InvalidArgumentException("For deletions, old_name is required");
    } elseif (!$config['delete']) {
        foreach (['name', 'route_base', 'action', 'id'] as $param) {
            if (empty($config[$param])) {
                throw new InvalidArgumentException("Missing required parameter: {$param}");
            }
        }
    }

    $menu = loadJson('menu');
    if (!isset($menu[$config['menu_section']])) {
        $menu[$config['menu_section']] = [];
    }

    $targetMenu = &$menu[$config['menu_section']];
    $modified = false;

    if ($config['delete']) {
        $originalCount = count($targetMenu);
        $targetMenu = array_values(array_filter(
            $targetMenu,
            fn($item) => strtolower(trim($item['label'])) !== strtolower(trim($config['old_name']))
        ));
        $modified = count($targetMenu) < $originalCount;
    } else {
        $newItem = [
            'label' => $config['name'],
            'name' => $config['name_prefix'] . Str::studly(strtr($config['name'], $config['slug_replace'])),
            'route' => "/{$config['route_base']}/{title?}",
            'action' => $config['action'],
            'url' => "/{$config['route_base']}/" .
                Str::slug(strtr($config['name'], $config['slug_replace'])) .
                '?id=' . $config['id'] . $config['url_suffix']
        ];

        $existingIndex = null;
        foreach ($targetMenu as $index => $item) {
            if (strtolower(trim($item['label'])) === strtolower(trim($config['old_name'] ?? ''))) {
                $existingIndex = $index;
                break;
            }
        }

        if ($existingIndex !== null) {
            $targetMenu[$existingIndex] = $newItem;
        } else {
            $targetMenu[] = $newItem;
        }
        $modified = true;
    }

    if ($modified) {
        Storage::disk('local')->put(
            'json/menu.json',
            json_encode($menu, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)
        );
    }

    return $modified;
}

function updateSubMenu($config)
{
    $defaults = [
        'delete' => false,
        'name' => null,
        'pl' => ['Programs', 'Career Programs'],
        'route_base' => null,
        'action' => null,
        'id' => null,
        'old_name' => null,
        'name_prefix' => 'menu.',
        'url_suffix' => '',
        'slug_replace' => ['&' => 'and'],
        'ms' => 'primary' // menu_section
    ];

    $config = array_merge($defaults, $config);
    $menu = loadJson('menu');
    $modified = false;

    foreach ($menu[$config['ms']] as $k1 => &$item) {
        if ($item['label'] !== $config['pl'][0]) {
            continue;
        }

        foreach ($item['sub']['menu'] as $k2 => &$subMenuItem) {
            if (($config['pl'][1] ?? '') !== $subMenuItem['label']) {
                continue;
            }

            $routeName = $subMenuItem['name'];
            $menuItems = &$subMenuItem['menu'];

            // Filter out the old item if it exists (for both update and delete cases)
            $menuItems = array_filter($menuItems, function ($item) use ($config) {
                return strtolower(trim($item['label'])) !== strtolower(trim($config['old_name']));
            });

            $modified = true;

            // If not deleting, add the new item
            if (!$config['delete']) {
                $menuItems[] = createMenuItem($config, $routeName);
            }

            break 2; // Exit both loops once we've found and processed our target
        }
    }

    if ($modified) {
        Storage::disk('local')->put(
            'json/menu.json',
            json_encode($menu, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)
        );

        try {
            Artisan::call('route:clear');
            if (App::environment('production')) {
                Artisan::call('route:cache');
            }
                 registerMenuRoutes($menu);
        } catch (\Exception $e) {
            Log::error('Route cache clear failed: '.$e->getMessage());
        }
    }

    return $modified;
}

 function createMenuItem($config, $routeName)
{
    return [
        "label" => $config['name'],
        "name" => $routeName . '.' . Str::studly(strtr($config['name'], $config['slug_replace'])),
        'route' => "/{$config['route_base']}/{title?}",
        'action' => $config['action'],
        'url' => "/{$config['route_base']}/" .
            Str::slug(strtr($config['name'], $config['slug_replace'])) .
            '?id=' . $config['id'] . $config['url_suffix']
    ];
}


function deleteAndUpdateMenu($name, $remove, $id, $delete = false,)
{

    $menu  = loadJson('menu');

    foreach ($menu as $key => $items) {
        foreach ($items as $x => $sub) {
            if ($sub['label'] == 'Programs') {
                if ($delete) {
                    $menu[$key][$x]['sub']['menu'] = array_filter($menu[$key][$x]['sub']['menu'], function ($value) use ($remove) {
                        return $value['label'] != $remove;
                    });
                    break;
                }
                $item = Arr::first($menu[$key][$x]['sub']['menu'], function ($value) use ($remove) {
                    return $value['label'] == $remove;
                });
                if ($item == null) {
                    $menu[$key][$x]['sub']['menu'][] = [
                        "label" => $name,
                        "name" => "menu.primary.departments." . Str::studly($name),
                        "route" => "/departments/{title?}",
                        "action" => "departments",
                        "url" => "/departments/" . Str::slug(str_replace('&', 'and', $name)) . '?id=' . $id
                    ];
                } else {
                    //remove the menu items if exists
                    $menu[$key][$x]['sub']['menu'] = array_filter($menu[$key][$x]['sub']['menu'], function ($value) use ($remove) {
                        return $value['label'] != $remove;
                    });
                    $menu[$key][$x]['sub']['menu'][] = [
                        "label" => $name,
                        "name" => "menu.primary.departments." . Str::studly(str_replace('&', 'and', $name)),
                        "route" => "/departments/{title?}",
                        "action" => "departments",
                        "url" => "/departments/" . Str::slug(str_replace('&', 'and', $name)) . '?id=' . $id
                    ];
                }
                break;
            }
        }
    }

    Storage::disk('local')->put('json/menu.json', json_encode($menu, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT,));
}


function afterDigit($str)
{
    $index = 0;
    foreach (str_split($str) as $key => $value) {
        if (ctype_digit($str[$key]) == false) {
            $index = $key;
            break;
        }
    }

    return Str::substr($str, $index);
}



function readImagePath($path, $after)
{

    return $after . '/' . Str::after($path, $after);
}


function dateRange($startDate, $endDate, &$current = null, $withDays = false)
{
    if (gettype($startDate) == 'string')
        $startDate = Carbon::parse($startDate);
    if (gettype($endDate) == 'string')
        $endDate = Carbon::parse($endDate);

    $dates = [];
    while ($startDate->lte($endDate)) {
        if ($withDays)
            $dates[$startDate->dayName] = $startDate->toDateString();
        else
            $dates[] = $startDate->toDateString();
        $startDate->addDay();
    }

    $current = array_key_exists(today()->toDateString(), array_flip($dates));
    return $dates;
}

function changeArrayCase(array $arr, $case = 'l')
{
    return array_map(fn($i) => match ($case) {
        'u' => strtoupper($i),
        'l' => strtolower($i),
    }, $arr);
}




function  readImageAsBase64($filePath)
{
    $path  = storage_path('app/public/assets/' . $filePath);
    $path  = is_file($path)
        ? $path :
        public_path('images/placeholders/placeholder-student.jpg');

    return  base64_encode(file_get_contents($path));
}




function  breadCrumbs($segments = null, $base = null, $home = 'Home', $class = "breadcrumb-item", $activeClass = 'active', $separatorIcon = '<i>&raquo;</i>',)
{
    $separator = '/';

    //extract uri path parts into an array
    if ($segments  ==  null)
        $breadcrumbs =  array_filter(explode('/', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)  ?? ''));
    else
        $breadcrumbs =  $segments;
    //determine the base url or domain
    if ($base ==  null)
        $base = (isset($_SERVER['HTTPS'])  ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];


    $last  =  end($breadcrumbs); //obtain the last piece of the path parts
    $crumbs[$home] = $base; //Our first crumb is the base url
    $current =  $crumbs[$home]; //set the current breadcrumb to base url

    //create valid urls from the breadcrumbs and store them in an array
    foreach ($breadcrumbs as $key => $piece) {

        //ignore file names and create urls from  directory path
        if (strstr($last, '.php') == false) {
            $current   =  $current . $separator . $piece;
            $crumbs[$piece] = $current;
        } else {

            if ($piece !== $last) {
                $current   =  $current . $separator . $piece;
                $crumbs[$piece] = $current;
            }
        }
    }


    $links = '';
    $count = 0;

    //create html tags for displaying the breadcrumbs
    foreach ($crumbs as $key => $value) :
        $x = array_filter(explode('/', parse_url($value, PHP_URL_PATH)  ?? ''));
        $last =  end($x);
        //this will add a class to the last link to control its appearance
        //$clas = ($count === count($crumbs) -1 ? 'current-crumb' : '' );

        //determine where to print separators
        $sepIcon = ($count > -1 && $count < count($crumbs) - 1 ? $separatorIcon  : '');
        $nohyphen  =  preg_replace('(-+)', ' ', $key);
        $icon = '';
        if ($nohyphen == 'admin') :
            $nohyphen =  'dashboard';
            $icon = '<i class="fas fa-dashboard fa-md  "></i>';
        endif;

        if ($count === count($crumbs) - 1)
            $links .= "<li class=\"$activeClass \" >$icon $nohyphen </li>";
        else
            $links .= "<li class=\"$class\"><a  href=\"$value\">$icon $nohyphen</a> $sepIcon </li>";

        $count++;

    endforeach;

    return $links;
}





function replaceNegatives($value, $out = '—')
{
    settype($value, 'double');
    if (($value * 1) < 0 || ($value * 1) ==  0)
        return $out;
    else
        return $value;
}

function _formatDate($strDate, $format = null)
{
    if ($format ==  null) return Carbon::parse($strDate);
    return Carbon::parse($strDate)->format($format);
}
function  adminBreadcrumb($class = "breadcrumb-item", $activeClass = 'active', $separatorIcon = '<i>&raquo;</i>',)
{
    #determine which page to send according to the request
    # last segments
    $segments =  array_slice(request()->segments(), 1);
    return breadCrumbs(
        $segments,
        url('portals/'),
        'admin',
        $class,
        $activeClass,
        $separatorIcon
    );
}



function getModelAsArray($collection, $fields)
{
    function getVal($item, $fields, &$data)
    {
        $arr = [];
        foreach ($fields as  $name) {
            $arr[] = $item[$name];
        }
        $data[] = $arr;
    }
    $data = [];
    foreach ($collection as  $item)
        getVal($item, $fields, $data);

    return $data;
}


function chainedAlpha($rounds)
{
    $alpha = 'A B C D E F G H I J K L M N O P Q R S T U V W X Y Z';
    $chain = explode(' ', $alpha);
    $completeChain = array_merge([], $chain);

    foreach ($chain as $key => $l) {
        if ($key > 0) {
            foreach ($chain as $i => $letter) {
                $completeChain[] = $chain[$key - 1] . $letter;
            }
        }
        if (($key + 1) == $rounds) break;
    }

    $indexdchain = [];
    foreach ($completeChain as $key => $letters) {
        $indexdchain[$key + 1] =  $letters;
    }

    return $indexdchain;
}




function hexToRgb($hex, $alpha = false)
{
    $hex      = str_replace('#', '', $hex);
    $length   = strlen($hex);
    $rgb['r'] = hexdec($length == 6 ? substr($hex, 0, 2) : ($length == 3 ? str_repeat(substr($hex, 0, 1), 2) : 0));
    $rgb['g'] = hexdec($length == 6 ? substr($hex, 2, 2) : ($length == 3 ? str_repeat(substr($hex, 1, 1), 2) : 0));
    $rgb['b'] = hexdec($length == 6 ? substr($hex, 4, 2) : ($length == 3 ? str_repeat(substr($hex, 2, 1), 2) : 0));
    if ($alpha) {
        $rgb['a'] = $alpha;
    }
    return $rgb;
}

function  months($num = false)
{
    $month = [];

    for ($m = 1; $m <= 12; $m++) {
        $month[] = $num ? $m : date('F', mktime(0, 0, 0, $m, 1, date('Y')));
    }
    return $month;
}

function startYear()
{
    return Carbon::parse(setting('start_date', 'school'))->format('Y');
}
function isPostAction($action)
{
    $segments = array_slice(request()->segments(), 1);
    if (is_array($action))
        return  in_array(end($segments), $action);
    else if (is_string($action))
        return end($segments) ==  $action;

    return false;
}
function deleteImageOf($model)
{
    if (property_exists($model, 'image'))
        Illuminate\Support\Facades\File::delete(getPahtOf($model, 'image'));

    if (property_exists($model, 'avatar'))
        Illuminate\Support\Facades\File::delete(getPahtOf($model, 'avatar'));

    if (property_exists($model, 'photo'))
        Illuminate\Support\Facades\File::delete(getPahtOf($model, 'photo'));
    unset($model);
}

function  getPahtOf($model, $prop)
{
    return public_path('assets' . Str::after($model[$prop], 'assets'));
}
function bestPost()
{
    return str_replace(' ', '', preg_replace('(\-+)', ' ', adminPath('post')));
}
function adminPath($path)
{


    $segments = array_slice(request()->segments(), 0);
    if (isset($segments[1]) && $segments[1] == 'ajax') {
        return match ($path) {
            'portal' => 'admin',
            'dashboard' => 'admin',
            'group' => $segments[2] ?? null,
            'post' => $segments[3] ?? null,
            'action' => $segments[4] ?? null,
        };
    } else
        return match ($path) {
            'portal' => 'admin',
            'dashboard' => 'admin',
            'group' => $segments[1] ?? null,
            'post' => $segments[2] ?? null,
            'action' => $segments[3] ?? null,
        };



    $index  =  array_search('portals', $segments);
    if ($index == false)
        $index =  array_search('printouts', $segments);

    $segments  = array_slice($segments, $index + 1);

    switch ($path) {
        case 'portal':
            if (isset($segments[0]))
                return  $segments[0];
            else return  null;

        case 'dashboard':
            if (isset($segments[1]))
                return  $segments[1];
            else return  null;
        case 'post':
            if (isset($segments[2]))
                return  $segments[2];
            else return  null;
        case 'action':
            if (isset($segments[3]))
                return  $segments[3];
    }


    return null;
}

function classNames($abrv = false)
{
    $format = setting('class_name', 'school');
    $format = strtolower($format);

    $result = [];
    $words = [
        'One' => 1,
        'Two' => 2,
        'Three' => 3,
        'Four' => 4,
        'Five' => 5,
        'Six' => 6
    ];

    if ($abrv) {
        if (str_contains(strtoupper($format), 'F'))
            return array_map(fn($n) => 'F.' . $n, $words);
        else return array_map(fn($n) => 'S.' . $n, $words);
    }





    foreach ($words as $k => $v) {
        switch ($format) {
            case 'form-word':
                $result[] = 'Form ' . $k;
                break;
            case 'form-#':
                $result[] = 'Form ' . $v;
                break;
            case 'senior-word':
                $result[] = 'Senior ' . $k;
                break;
            case 'senior-#':
                $result[] = 'Senior ' . $v;
                break;
            case 's.#':
                $result[] = 'S.' . $v;
                break;
        }
    }




    return $result;
}

function classShortNames($names)
{
    return implode(', ', array_map(function ($k) {
        if (str_contains($k, 'One'))
            return "S.1";
        elseif (str_contains($k, 'Two'))
            return "S.2";
        elseif (str_contains($k, 'Three'))
            return "S.3";
        elseif (str_contains($k, 'Four'))
            return "S.4";
        elseif (str_contains($k, 'Five'))
            return "S.5";
        elseif (str_contains($k, 'Six'))
            return "S.6";
    }, $names));
}




function  generateAdmissionCode($format, $count = 1)
{

    if (preg_match('/^[a-zA-Z]+-0{3,6}-(####|##){1}/iDmUuX', $format)) {
        $parts  = explode('-', $format);
        $yearDigit = '';
        if (strlen(end($parts)) >= 2 && strlen(end($parts)) < 4) {
            $parts[count($parts) - 1] = "##";
            $yearDigit = today()->format('y');
        } else if (strlen(end($parts)) >= 4) {
            $parts[count($parts) - 1] = "####";
            $yearDigit = today()->format('Y');
        }

        $toAdd = intval('1' . $parts[1]) - 1;

        if ($count >= $toAdd) {
            $year = ((int)today()->format('y'));
            $endDigit = $year  % 10;
            $toAdd = (int) ($toAdd / ($year + $endDigit));
        } else {
            $toAdd = intval($parts[1]) + $count;
        }



        return  $parts[0] . str_pad($toAdd, strlen($parts[1]), '0', STR_PAD_LEFT) . $yearDigit;
    }
    return 'Opps!, not correct';
}




function  generateIndex($format, $count = 1)
{
    if (preg_match('/^(\d){3}/iDmUuX', $format)) {
        return  str_pad($count, strlen($format), '0', STR_PAD_LEFT);
    }
    return 'Error';
}



function  hyphen($str)
{

    return  preg_replace('(\s+)',  '-', strtolower($str));
}

function  getCSSFor($key, $file = 'shapes')
{
    $path  =  resource_path('/css/') . $file . '.css';
    $css  =  file_get_contents($path);
    $cssArray = preg_split("/(\/\*\*BLOCK\*\/)/", $css);
    foreach ($cssArray as  $styles) {
        if (strstr($styles, $key)) {
            return '<style>' . $styles . '</style>';
        }
    }
    return  '';
}

function  getResourceScript($file = 'common')
{
    $path  =  resource_path('/js/') . $file . '.js';
    $js  =  file_get_contents($path);
    return '<script>' . trim($js) . '</script>';;
}

function  unsetKeys($keys, &$array)
{
    foreach ($keys as $key) {
        unset($array[$key]);
    }
}

function  truncate($str, $left, $url = null, $class = 'read-more')
{
    $leftStr =  substr($str, 0, $left);
    $right =  substr($str, $left, strlen($str));
    $link  =  "<a data-right=\"$right\" class=\"$class\" href=\"$url\" >read more</a>";
    $excerpt =  $leftStr;
    $excerpt .= "<span class=\"dots\">... </span>";
    $parentClass = '';
    if ($url !=  null) {
        $excerpt .= $link;
        $parentClass = 'excerpt-parent';
    }




    if (strlen($str) <= $left)
        $excerpt = $str;

    $parent  =  <<<EOD
    <div  class="$parentClass" data-excerpt="true">
      $excerpt
    </div>
EOD;

    return $parent;
}

function formatPR($number, $uac = false)
{

    if ($number == 0 && !$uac) {
        return '–';
    } else if ($uac && $number == 0)
        return $number;

    if ($number > 0 && $number < 10)
        return '0' . $number;
    return $number;
}
if (!function_exists('storeNamedFile')) :
    /**
     * @param Request $request the http request
     * @param string $file the uploaded file key
     * @param string  $codeID the inserted code id
     * @param string $name the code name for this uploaded file
     */
    function storeNamedFile(Request $request, $file, $hash_name = false, $name = '',  $path = "assets/images/", $thumbnail = null)
    {
        if ($request->hasFile($file)) {
            if (!File::exists(storage_path('app/public/' . $path))) {
                File::makeDirectory(storage_path('app/public/' . $path), 0755, true);
            }
            $fileName  = $request->file($file)->getClientOriginalName();
            if ($name != null)
                $fileName = Str::slug($name);


            if ($hash_name) {
                $namehash =  hash('md5', basename($fileName) . Carbon::now());
                $fileName = $namehash;
            }
            $fileName .= '.' . strtolower($request->file($file)->getClientOriginalExtension());
            $filepath  = $path . $fileName;

            if (Storage::exists(public_path($filepath))) {
                Storage::delete(public_path($filepath));
            }
            $path  = $request->file($file)->storeAs($path, $fileName, 'public');
            optimizeThis($path); //optimize the stored image
            if ($thumbnail != null && $path != null) {
                saveThumbnailImage($filepath, $thumbnail);
            }

            return Str::afterLast($path, '/');
        }
        return null;
    }
endif;


if (!function_exists('updateNamedFile')) :
    /**
     * @param Request $request the http request
     * @param string $file the uploaded file key
     * @param string  $codeID the inserted code id
     * @param string $name the code name for this uploaded file
     */
    function updateNamedFile(Model $model, $file,  $name = '')
    {
        if (request()->hasFile($file)) {

            $time  =  today()->format('F') . today()->format('Y');
            $path  = 'assets/' . adminPath('post') . '/' . $name . $time . '/';
            $resource =  storeNamedFile(request(), 'resource', false, request('name'), $path);

            if ($resource !=  null && isset($model[$file]) && is_file($model->getResourcePath($file)))
                File::delete($model->getResourcePath($file));

            if ($resource !=  null)
                return $model->update([$file => $path . $resource]);
        }
        return false;
    }
endif;

if (!function_exists('storeImage')) :
    /**
     * @param Request $request the http request
     * @param string $file the uploaded file key
     * @param string  $codeID the inserted code id
     * @param string $name the code name for this uploaded file
     */
    function storeImage(Request $request, $file, $hash_name = false,  $path = "assets/images", $thumbnail = null)
    {
        if ($request->hasFile($file)) {
            //create a directory
            //when updating assets, first delete the old asset
            //and store a new one . $path
            if (!File::exists(storage_path('app/public/' . $path))) {
                File::makeDirectory(storage_path('app/public/' . $path), 0755, true);
            }

            $fileName  =
                $request->file($file)->getClientOriginalName();
            if ($hash_name) {
                $namehash =  hash('md5', basename($fileName) . Carbon::now());
                $fileName = $namehash;
            }
            $fileName .= '.' . strtolower($request->file($file)->getClientOriginalExtension());

            $filepath  = $path . $fileName;

            //when updating assets, first delete the old asset
            //and store a new one
            //$img = Image::make($request->file('photo')->getRealPath());
            if (Storage::exists(storage_path('app/public/' . $filepath))) {
                Storage::delete(storage_path('app/public/' . $filepath));
            }
            $path  = $request->file($file)->storeAs($path, $fileName, 'public');
            optimizeThis($path); //optimize the stored image
            if ($thumbnail != null && $path != null) {
               // saveThumbnailImage($filepath, $thumbnail);
            }
            return  $path;
        }
        return null;
    }
endif;

function optimizeThis($path)
{
   // app(Spatie\ImageOptimizer\OptimizerChain::class)->optimize($path);
}



function saveThumbnailImage($path, $size)
{
    $size =  config('app.image_sizes.' . $size);

    $dir = Str::beforeLast($path, '/') . '/thumbnails';
    $name =  Str::afterLast($path, '/');

    if (file_exists(storage_path('app/public/' . $dir)) ==  false)
        File::makeDirectory(storage_path('app/public/' . $dir), 0755, true);

    $image  =  Image::read(storage_path('app/public/' . $path));

    if (is_array($size)) {
        $w = $size[0];
        $h =  $size[1];
    } else {
        $w = $size  * $image->width();
        $h =  $size  * $image->height();
    }



    if ($image->width() >  700)
        $image->resize($w, $h);
    $image->save(storage_path('app/public/' . $dir . '/' . $name), 50);
    return $dir . '/' . $name;
}

function getIp()
{
    foreach (array('HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR') as $key) {
        if (array_key_exists($key, $_SERVER) === true) {
            foreach (explode(',', $_SERVER[$key]) as $ip) {
                $ip = trim($ip); // just to be safe
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                    return $ip;
                }
            }
        }
    }
    if (env('APP_ENV') == 'local')
        return '197.239.10.205';
    return request()->ip(); // it will return the server IP if the client IP is not found using this method.
}

function countryInfo()
{
    $ip  = getIp();

    return ['country' => 'Uganda'];
}


if (!function_exists('uploadMultiple')) :
    function uploadMultiple(Request $request, $file, $hash_name = true,  $path = "assets/images/", $thumbnail = null)
    {
        $paths = [];
        if ($request->hasFile($file)) {
            $dir = null;
            //create a directory
            //when updating assets, first delete the old asset
            //and store a new one
            if (Storage::exists('public/' . $path) == false) {
                // Storage::makeDirectory('public/'.$path);
                File::makeDirectory('public/' . $path, 0755, true);
            }
            foreach ($request->file($file) as $file) {
                $fileName  = $file->getClientOriginalName();
                $namehash = '';
                if ($hash_name)
                    $namehash =  hash('md5', basename($fileName) . Carbon::now());

                $fileName = $namehash . '.' . strtolower($file->getClientOriginalExtension());
                $file->move(storage_path('app/public') . '/' . $path, $fileName);
                array_push($paths, $path . '' . $fileName);

                if ($thumbnail)
                    saveThumbnailImage($path . $fileName, $thumbnail);
            }
        }
        return $paths;
    }
endif;

if (!function_exists('storePostImage')) :
    function  storePostImage(Request $request, $post = 'posts', $path = 'assets/images/')
    {
        $path  = $path . $post;
        $imageName  =  storeImage($request, "body_image", true, $path);
        $link =  asset($path) . '/' . $imageName;
        return ['link' => $link];
    }

endif;

if (!function_exists('setting')) :
    function  setting($key, $group = "general", $val = null, $def = null)
    {
        if ($val == null) {
            return  settings()->group($group)->get($key, $def);
        } else
            settings()->group($group)->set($key, $val);
    }

endif;

if (!function_exists('datePart')) :
    function  datePart($dateRange, $dir = 'left')
    {
        $start = Carbon::parse(trim(Str::before($dateRange, '-')));
        $ends = Carbon::parse(trim(Str::after($dateRange, '-')));
        return match ($dir) {
            'left' => $start,
            'right' => $ends,
        };
    }

endif;

function sitePermissions($models = [], $create = false)
{
    $ms = require dirname(__FILE__, 2) . '/custom/permissions.php';
    $models =   array_merge($models, array_values($ms));
    $permissions =  [];
    foreach ($models as $model) {
        $className =  strtolower(Str::plural($model));
        array_push($permissions, permissionFor($className, $create));
    }

    return $permissions;
}

function sysPermissions()
{
    $path  =  app_path('/custom/permissions.php');
    $permissions  =  require $path;
    if (!is_array($permissions)) $permissions = [];
    return $permissions;
}

function permissionFor($className, $create)
{
    $permissions  =  [];
    foreach (['Browse', 'Read', 'Edit', 'Add', 'Delete'] as $item) {
        $pms = $item . ' ' . $className;
        $permissions[$className][] = $pms;
        if ($create)
            Spatie\Permission\Models\Permission::findOrCreate($pms);
    }

    return $permissions;
}

function buildDefaultRoles()
{
    $roles  =  config('app.default_roles');
    foreach ($roles as $role)
        \Spatie\Permission\Models\Role::findOrCreate($role);
}

if (!function_exists('arrayToString')) :
    function  arrayToString($arr)
    {
        $strArr = '"[';
        if (is_array($arr)) :
            foreach ($arr as $i => $item)
                $strArr = $strArr . $item . ($i < count($arr) - 1 ? ',' : '');
            return $strArr . ']"';
        endif;

        return  [];
    }
endif;


if (!function_exists('formatJsDate')) :

    function formatJsDate($date)
    {
        #covert from yyyy-mm-dd to mm/dd/yyyy
        $date =  explode('-', $date);
        return   $date[1] . '/' . $date[2]  . '/' . $date[0];
    }
endif;

if (!function_exists('prefectDate')) :

    function prefectDate($start, $end)
    {
        $when = Str::before($start, '-');
        $when .= '-' . Str::before($end, '-');
        return $when;
    }
endif;
if (!function_exists('_h')) :

    function _h($subject)
    {

        return preg_replace('(\s+)', '-', $subject);
    }
endif;

if (!function_exists('formatDateTime')) :

    function formatDateTime($date)
    {

        return $date->toDateString() . ' ' . $date->format('g:i A');
    }
endif;
if (!function_exists('_h')) :

    function _h($subject)
    {
        return Str::slug($subject);
    }
endif;


if (!function_exists('addMetaTags')) :
    function addMetaTags($metas)
    {
        if (!is_array($metas) || count($metas) === 0)
            return '';

        $content  = '';
        foreach ($metas as $key => $value)
            $content .= "\n<meta name=\"$key\" content=\"$value\" />";
        return  $content;
    }
endif;

if (!function_exists('addMetaTag')) :
    function addMetaTag($metas)
    {
        if (!is_array($metas) || count($metas) === 0)
            return '';

        $content  = '';
        foreach ($metas as $key => $value)
            $content .= "\n<meta name=\"$key\" content=\"$value\" />";
        return  $content;
    }
endif;

if (!function_exists('getMetaItem')) :
    function getMetaItem($item)
    {
        $name  =  str_replace('.', '_', request()->route()->getname());
        return  __('pages.' . $name . '.meta.' . $item);
    }
endif;
if (!function_exists('addOpengraph')) :
    function addOpengraph($metas)
    {

        if (!is_array($metas) || count($metas) === 0)
            return '';

        $content  = '';
        foreach ($metas as $key => $value) :
            $image  = ($key === 'image' ? asset('assets/images/graph/' . $value) : $value);
            $content .= "\n<meta property=\"og:$key\" content=\"$image\" />";
        endforeach;
        return  $content;
    }
endif;

function getMigrations()
{
    $mg =  DB::table('migrations')->latest('batch')->first();
    $mgs =  DB::table('migrations')->where('batch', $mg->batch)->get();
    $migrations = [];
    foreach ($mgs as $key => $migration)
        $migrations[] =  require(database_path('/migrations/' . $migration->migration . '.php'));
    return $migrations;
}

function copyMigrationsJson()
{
    $directories = File::directories(storage_path('app/updates'));
    foreach ($directories as $key => $path) {
        File::copy(storage_path('app/json/migrations.json'), $path . '/migrations.json');
    }
}

function  runMigrationJson($subdomain, $deleteFile = true)
{

    $file = storage_path('app/updates/' . $subdomain . 'migrations.json');
    $migrations = loadJson(path: $file);
    foreach ($migrations as $name => $migration) {
        Artisan::call('migrate --path=database/migrations/' . $name . '.php');
        \Log::info('database update:  (' . $name . ') of ' . now());
    }
    if ($deleteFile)
        File::delete($file);
}

#define a function to load json data froma file
if (!function_exists('storeJson')) :
    /**
     * @param $fileName the file name to load
     * json data from
     * @param array  $data the array to encode as json
     */
    function storeJson($fileName, array $data)
    {
        $fileName = (Str::contains($fileName, '.json') ?
            $fileName : $fileName . '.json');

        $content =  json_encode($data, JSON_PRETTY_PRINT);

        $content  = Storage::disk('local')
            ->put('/json/' . $fileName, $content);
    }
endif;


#define a function to load json data froma file
if (!function_exists('loadJson')) :
    /**
     * @param $fileName the file name to load
     * json data from
     */
    function loadJson($fileName = '',  $key = null, $path = null)
    {

        $fileName = (Str::contains($fileName, '.json') ?
            $fileName : $fileName . '.json');

        //read json file by path
        if ($path !== null) {
            $content =  File::get($path);
            if (strlen(trim($content)) == 0) return [];
            return json_decode($content, true);
        }


        $content  = Storage::disk('local')
            ->get('/json/' . $fileName);

        if (strlen(trim($content)) == 0) return [];

        $data  = json_decode($content, true);

        if ($key !== null && is_string($key))
            $data  = $data[$key];
        return  $data;
    }
endif;








function iconOf($type)
{
    return   asset('images/icons/files/' . $type . '.png');
}


function is_connected()
{
    $connected  =  @fsockopen('www.google.com', 80);
    if ($connected) {
        fclose($connected);
        return true;
    }

    return false;
}


if (!function_exists('title_case')) :
    function title_case($str)
    {
        return ucwords(strtolower($str));
    }
endif;

if (!function_exists('create_symbolic_links')) :
    function create_symbolic_links()
    {
        $paths = loadJson('symbolic');

        foreach ($paths['public'] as $path) {
            try {
                $path = rtrim($path, '/');

                if (config('app.env') == 'local') {
                    // Local environment handling
                    $targetPath = storage_path('app/public' . $path);
                    $linkPath = public_path($path);

                    // Ensure target directory exists in storage
                    if (!File::exists($targetPath)) {
                        File::makeDirectory($targetPath, 0755, true);
                    }

                    // Remove existing link/file/directory if it exists
                    if (File::exists($linkPath)) {
                        if (is_link($linkPath)) {
                            unlink($linkPath);
                        } elseif (is_dir($linkPath)) {
                            File::deleteDirectory($linkPath);
                        } else {
                            File::delete($linkPath);
                        }
                    }

                    // Create parent directory for the symlink if needed
                    if (!File::exists(dirname($linkPath))) {
                        File::makeDirectory(dirname($linkPath), 0755, true);
                    }

                    // Create the directory symlink
                    symlink($targetPath, $linkPath);

                } else {
                    // Production environment handling
                    executeCommand('public', $path);
                }

            } catch (\Exception $e) {
                logger()->error("Failed to create public symlink for {$path}: " . $e->getMessage());
                continue;
            }
        }
    }
endif;

function executeCommand($name, $path)
{
    switch ($name):
        case 'public':
            $cmd = 'ln -s ' . public_path($path);
            break;
        case 'storage':
            $cmd = 'ln -s ' . storage_path('app/' . $path);
            break;

    endswitch;

    $cmd .= ' ' . $_SERVER['DOCUMENT_ROOT'] . '/';
    $process = Process::fromShellCommandline($cmd);
    $process->run();
}

function executeCommand2($type, $path)
{
    try {
        $path = rtrim($path, '/');
        $documentRoot = rtrim($_SERVER['DOCUMENT_ROOT'], '/');

        $target = $documentRoot . '/../storage/app/public' . $path;
        $link = $documentRoot . $path;

        // Ensure target is a directory
        if (!is_dir($target)) {
            File::makeDirectory($target, 0755, true);
        }

        // Remove existing link if it exists
        if (file_exists($link)) {
            if (is_link($link)) {
                unlink($link);
            } elseif (is_dir($link)) {
                File::deleteDirectory($link);
            } else {
                File::delete($link);
            }
        }

        // Create parent directory for the symlink if needed
        if (!File::exists(dirname($link))) {
            File::makeDirectory(dirname($link), 0755, true);
        }

        // Create the directory symlink
        $cmd = "ln -sfn " . escapeshellarg($target) . " " . escapeshellarg($link);
        $process = Process::fromShellCommandline($cmd);
        $process->run();

        if (!$process->isSuccessful()) {
            throw new \RuntimeException("Symlink command failed: " . $process->getErrorOutput());
        }

        return true;

    } catch (\Exception $e) {
        logger()->error("Failed to execute {$type} symlink command for {$path}: " . $e->getMessage());
        throw $e;
    }
}

if (!function_exists('fileExists')) :
    function fileExists($path)
    {
        return !is_dir($path) && file_exists($path);
    }
endif;


function registerMenuRoutes($menu)
{
    foreach ($menu as $item) {
        try {
            // Skip if route name already exists or required fields are missing
            if (Route::has($item['name'] ?? '') ||
                empty($item['route']) ||
                empty($item['action'])) {
                continue;
            }

            // Register the route
            Route::get($item['route'], [PagesController::class, $item['action']])
                ->name($item['name']);

            // Recursively register submenu routes
            if (isset($item['sub']['menu'])) {
                registerMenuRoutes($item['sub']['menu']);
            }
            if (isset($item['menu'])) {
                registerMenuRoutes($item['menu']);
            }

        } catch (\Exception $e) {
            Log::error("Failed to register route {$item['name']}: ".$e->getMessage());
        }
    }
}
