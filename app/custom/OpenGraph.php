<?php
namespace App\custom;
    class  OpenGraph{

        private   $properties ;
        private   $metaPrefix;

        public function __construct(String $metaPrefix = 'og', Array $properties = []){
            $this->properties = $properties;
            $this->metaPrefix = $metaPrefix;

        }


        public function addSiteName($value=null){

            if(count($this->properties) === 0 && $value === null )
              return '';

            $value = ($value === null ? $this->properties['site_name']  : $value );
            return  $this->addOG("site_name", $value);
        }

        public function addSiteType($value=null){

            if(count($this->properties) === 0 && $value === null )
              return '';

            $value = ($value === null ? $this->properties['type']  : $value );
            return  $this->addOG("type", $value);
        }

        public function addAppId($value=null){
            if(count($this->properties) === 0 && $value === null )
              return '';

            $value = ($value === null ? $this->properties['app_id']  : $value );
            return  $this->addOG("app_id", $value);
        }

        public function addLocale($value=null){
            if(count($this->properties) === 0 && $value === null )
              return '';

            $value = ($value === null ? $this->properties['locale']  : $value );
            return  $this->addOG("locale", $value);
        }

    public function addTitle($value=null){

        if(count($this->properties) === 0 && $value === null )
          return '';

        $value = ($value === null ? $this->properties['title']  : $value );
        return  $this->addOG("title", $value)."\r"
        .$this->addTwitterOG("title", $value);


    }


    public function addThemeColor($value=null){
        if(count($this->properties) === 0 && $value === null )
          return '';
        $value = ($value === null ? $this->properties['color']  : $value );
        return  $this->addMeta("theme-color", $value)."\r";
    }


    public function addDescription($value=null){

        if(count($this->properties) === 0 && $value === null )
          return '';

        $value = ($value === null ? $this->properties['description']  : $value );

        return  $this->addOG("description", $value)."\r"
        .$this->addTwitterOG("description", $value);
    }

    public function addUrl($value=null){
        if(count($this->properties) === 0 && $value === null )
          return '';

        $value = ($value === null ? $this->properties['url']  : $value );
        return  $this->addOG("url", $value);
    }

    public function addTag($value=null){
        if(count($this->properties) === 0 && $value === null )
          return '';

        $value = ($value === null ? $this->properties['tag']  : $value );
        return  $this->addOG("tag", $value);
    }

    public function addImage($value=null){
        if(count($this->properties) === 0 && $value === null )
          return '';

        $value = ($value === null ? $this->properties['image']  : $value );
        return  $this->addOG("image", $value);
    }

    public function addImageWidth($value=null){
        if(count($this->properties) === 0 && $value === null )
          return '';

        $value = ($value === null ? $this->properties['width']  : $value );
        return  $this->addOG("width", $value);
    }

    public function addImageSize($w=720,$h=200){
        $meta  = $this->addOG("width", $w);
        $meta .="\r". $this->addOG("height", $h);
        return $meta;
    }


    public function addImageHeight($value=null){
        if(count($this->properties) === 0 && $value === null )
          return '';

        $value = ($value === null ? $this->properties['height']  : $value );
        return  $this->addOG("height", $value);
    }

    private  function addOG($key, $value){
        return
        "<meta property=\"{$this->metaPrefix}:$key\" content=\"$value\" />";
    }

    private  function addTwitterOG($key, $value){
        return
        "<meta name=\"twitter:$key\" content=\"$value\" />";
    }

    public  function addMeta($key, $value){
        return
        "<meta name=\"$key\" content=\"$value\" />";
    }


    public function addAll($keys = []){
     $data  = [];
     if( count($keys) > 0){
       foreach($keys as $key)
        $data[$key] =  $this->properties[$key] ?? '';
     }else {
        $data =   $this->properties;
     }
     return  $this->addMetas($data);
    }

    public function addCommon(){
        $content  = $this->addSiteName(config('app.name'));
        $content  .= $this->addAppId('2567282760204773');
        $content  .= $this->addSiteType('website');
        $content  .= $this->addLocale('en');
        return  $content;
       }

   private  function addMetas($data){
     $content =  '';
    foreach ($data as $key => $value)
        $content .= $this->addOG($key,$value );
    return   $content;
    }

}#end class
