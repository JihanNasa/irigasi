<?php

include_once "html.php";
//
class CNavPages
{
    private $nav;
    private $param;
    private $chpar;
    private $tipe;

    // tipe 0: < PAGE >
    // tipe 1: PAGE go 1 ... 4 5 6 ... 20
    public function __construct($tipe)
    {
        $this->tipe = $tipe;
    }

    public function getHtml($formparam, $curpage, $numpages)
    {
        return ($this->tipe == 0 ? $this->makeNavigator0($formparam, $curpage, $numpages) : $this->makeNavigator1($formparam, $curpage, $numpages));
    }

    private function navPageButton($p, $disable = false)
    {
        $tag = ($disable ? 'b' : 'a');
        return ($disable ? "<b class='button'>$p</b>" : "<a class='button' href='./?$this->param=$p'>$p</a>");
    }

    private function makeCommands($formparam)
    {
        $commands = "";
        $ap = split("&", $formparam);
        foreach ($ap as $p) {
            list($cmd, $cmdval) = split("=", $p);
            $commands .= "<input type='hidden' name='$cmd' value='$cmdval' />";
        }
        return $commands;
    }

    private function makeNavigator0($formparam, $curpage, $numpages)
    {
        global $g;
        // 1   2  3  4  5
        // 16 17 18 19 20
        if ($numpages < 2) {
            return "";
        }
        //
        $this->param = htmlspecialchars((empty($formparam) ? '' : "$formparam&")."hlm", ENT_QUOTES);
        $pref = ($curpage < 2 ? 1 : $curpage - 1);
        $next = ($curpage < $numpages ? $curpage + 1 : $numpages);

        $buttons = "<a href='./?$this->param=$pref' class='navKiri'>Sebelumnya</a>";

        if ($numpages > 5) {
            $akhir = ($curpage > ($numpages - 3) ? $numpages : $curpage + 2);
            if ($akhir < 6) {
                $akhir = 5;
            }
            for ($i = $akhir - 4; $i <= $akhir; $i++) {
                $buttons .= $this->navPageButton($i, $i == $curpage);
            }
        } else {
            for ($i = 1;$i <= $numpages;$i++) {
                $buttons .= $this->navPageButton($i, $i == $curpage);
            }
        }

        $buttons .= "<a href='./?$this->param=$next' class='navKanan'>Berikutnya</a>";

        //
        return ($buttons);
    } // eof makeNavigator1

    private function makeNavigator1($formparam, $curpage, $numpages)
    {
        global $g;
        // 1 .  4  5  6  . 20 dif > 3
        // 1 2  3  4  5  . 20 dif <= 3
        // 1 . 15 16 17  . 20 dif > 3
        // 1 . 16 17 18 19 20 dif <= 3
        if ($numpages < 2) {
            return "";
        }
        //
        //
        $pages = "<div $this->align><form method='get' action='{$root}{$g->docpath}/' class='navPages'>"
                . makeCommands($formparam)
                . "Hlm: <input type='text' name='gohlm' value='$curpage' size='2' style='text-align: center' /> "
                . "<input type='submit' class='navButtonPage' value='Go' />&nbsp;&nbsp;&nbsp;&nbsp;";
        if ($numpages > 7) {
            // 1 . cur-1 cur cur+1 . max
            $cur = $curpage;
            if ($cur <= 4) {
                $cur = 4;
            }
            if ($cur >= ($numpages - 3)) {
                $cur = ($numpages - 3);
            }
            $pages .= $this->navPageButton(1, $curpage == 1);
            $pages .= $this->navPageButton($cur == 4 ? "2" : "...", $cur > 4 || $curpage == 2);
            $page = $cur - 1;
            while ($page <= $cur + 1) {
                $pages .= $this->navPageButton($page, $curpage == $page);
                $page++;
            }
            $pages .= $this->navPageButton(($page + 1) == $numpages ? "$page" : "...", ($page + 1) < $numpages || $curpage == $page);
            $pages .= $this->navPageButton($numpages, $curpage == $numpages);
        } else {
            for ($i = 1;$i <= $numpages;$i++) {
                $pages .= $this->navPageButton($i, $i == $curpage);
            }
        }
        $pages .=  "</form></align>";
        return ($pages);
    } // eof makeNavigator1

    public function nomorHlm()
    {
        if ($this->tipe == 0) {
            return (isset($_GET["hlm"]) ? (int)($_GET["hlm"]) : 0);
        } else {
            return (isset($_POST["hlm"]) ? (int)($_POST["hlm"]) : 0);
        }
    }
}
