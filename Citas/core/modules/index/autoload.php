<?php
// autoload.php actualizado

spl_autoload_register(function ($modelname) {

    if (Model::exists($modelname)) {
        include Model::getFullPath($modelname);
    }

    if (Form::exists($modelname)) {
        include Form::getFullPath($modelname);
    }

});
?>