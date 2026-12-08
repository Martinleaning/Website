<?php
class RiggingselectorSelectorModuleFrontController extends ModuleFrontController
{
  public function initContent()
  {
    parent::initContent();
    if (Tools::getIsset('json')) {
      header('Content-Type: application/json; charset=utf-8');
      $p=_PS_MODULE_DIR_.'riggingselector/views/data/boats.json';
      echo file_exists($p)? Tools::file_get_contents($p) : '[]';
      exit;
    }
    if (Tools::getIsset('diag')) {
      header('Content-Type: text/plain; charset=utf-8');
      $p=_PS_MODULE_DIR_.'riggingselector/views/data/boats.json';
      echo "Riggingselector v1.4.15\n";
      echo "File: $p\n";
      echo "Exists: ".(file_exists($p)?'yes':'no')."\n";
      if (file_exists($p)) {
        $raw=Tools::file_get_contents($p);
        echo "Bytes: ".strlen($raw)."\n";
        $data=@json_decode($raw,true);
        echo "JSON decode: ".(is_array($data)?'ok':'failed')."\n";
        if (is_array($data)) echo "Items: ".count($data)."\n";
      }
      exit;
    }
    $p=_PS_MODULE_DIR_.'riggingselector/views/data/boats.json';
    $json = file_exists($p)? Tools::file_get_contents($p):'[]';
    $this->context->smarty->assign(['rigsel_json'=>$json]);
    $this->setTemplate('module:riggingselector/views/templates/front/selector.tpl');
  }
}
