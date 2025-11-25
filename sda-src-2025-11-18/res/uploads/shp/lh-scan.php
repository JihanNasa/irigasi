
<?php

function create_zip($filename)
{
    $za = new ZipArchive();

    $za->open($filename);
    // print_r($za);
    // var_dump($za);
    // echo "numFiles: " . $za->numFiles . "\n";
    // echo "status: " . $za->status  . "\n";
    // echo "statusSys: " . $za->statusSys . "\n";
    // echo "filename: " . $za->filename . "\n";
    // echo "comment: " . $za->comment . "\n";

    $fh = array();
    for ($i = 0; $i < $za->numFiles; $i++) {
        //echo "index: $i\n";
        $fa = $za->statIndex($i);
        $fx = substr($fa["name"], -4);
        if ($fx === ".shp" || $fx === ".prj" || $fx === ".dbf") {
            $fy = explode("/", substr($fa["name"], 0, strlen($fa["name"]) - 4));
            $fn = $fy[0]."/".$fy[count($fy) - 1];
            $fh[$fn][(isset($fh[$fn]) ? count($fh[$fn]) : 0) + 1] = [$fy[count($fy) - 1] . $fx, $i];
            // echo $fn;
            // echo "\n";
        }
        // print_r($fa);
    }
    // print_r($fh);
    // return;
    foreach ($fh as $fn => $fe) {
        //echo $fn."\n";
        @mkdir(explode("/", $fn)[0]);
        $zip = new ZipArchive();
        if ($zip->open($fn . ".zip", ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            exit("cannot open <$zip>\n");
        }
        foreach ($fe as $fx) {
            $zip->addFromString($fx[0], $za->getFromIndex($fx[1]));
        }
        $zip->close();
    }

    $za->close();
    // echo "numFile:" . $za->numFiles . "\n";
}

foreach (scandir("./src/") as $dir) {
    if ($dir == "." || $dir == "..") {
        continue;
    }
    $fn = "./src/".$dir;
    $fx = substr($fn, -4);
    if ($fx == ".zip") {
        create_zip($fn);
    }
}


?>
