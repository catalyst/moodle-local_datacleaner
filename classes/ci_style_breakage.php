<?php
namespace local_datacleaner;

class ci_style_breakage {
  public $badlyindented = array(1,2,3);

    function nodocblock($a){
        if($a==1){ return "yes" ;}
        return 'no';
    }
}
