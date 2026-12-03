<?php

namespace App\Traits;

trait StatusTrait
{
    public function statusString($type)
    {
        $status = [];
        if ($type == 'so') {
            return $status = ["Created", "Invoiced", "Shipped", "Paid", "Completed"];
        }
        if ($type == 'po') {
            return $status = ["Created", "Ordered", "Shipped", "Received", "Invoiced", "Paid", "Completed"];
        }
        if ($type == 'qs') {
            return $status = ['Created', 'Delivered', 'Reviewed', 'Accepted', 'Rejected'];
        }
    }
    public function isLatestPHPVersion()
    {
        if (version_compare(PHP_VERSION, '8.0.0') >= 0 || version_compare(PHP_VERSION, '7.0.0')) {
            return true; // PHP is running on greater version than PHP 8.0.0
        } else {
            return false;  // PHP is running on 5.6 version
        }
    }

    public function setbit($val, $bit)
    {
        if ($this->readbit($val, $bit)) return $val;
        //return $val += '0x'.dechex(1<<($bit));
        if ($this->isLatestPHPVersion()) {
            return $val += hexdec('0x' . dechex(1 << ($bit))); //PHP Warning: A non-numeric value encountered
        } else {
            return $val += '0x' . dechex(1 << ($bit));
        }
    }

    public function clearbit($val, $bit)
    {
        if (!$this->readbit($val, $bit)) return $val;
        return $val ^ (0 + ('0x' . dechex(1 << ($bit))));
    }
    public function readbit($val, $bit)
    {
        // PHP Fatal error:  Uncaught TypeError: Unsupported operand types: string & int
        if (!$val) {
            $val = null;
        }
        //return ($val&(0+('0x'.dechex(1<<($bit)))))?'1':'0';
        if ($this->isLatestPHPVersion()) {
            return ($val & (0 + hexdec('0x' . dechex(1 << ($bit))))) ? '1' : '0'; //PHP Warning: A non-numeric value encountered
        } else {
            return ($val & (0 + ('0x' . dechex(1 << ($bit))))) ? '1' : '0';
        }
    }
    public function getStatusIndex($statString, $type)
    {
        $sostatus = $this->statusString($type);
        $noofpickrows = sizeof($sostatus);
        for ($i = 0; $i < $noofpickrows; $i++) {
            $pickListValue = $sostatus[$i];
            if (strcasecmp($statString, $pickListValue) == 0) {
                return $i;
            }
        }
        return -1;  // not found
    }

    public function setStatusChecked($statStr, $statuscode, $type)
    {
        $ind = $this->getStatusIndex($statStr, $type);
        if ($ind == -1) {
            return $statuscode;
        }
        return $this->setbit($statuscode, 2 * $ind);
    }

    public function getStatusChecked($statStr, $statuscode, $type)
    {
        $ind = $this->getStatusIndex($statStr, $type);
        if ($ind == -1) {
            return 0;
        }
        return $this->readbit($statuscode, 2 * $ind);
    }

    public function getStatusAsString($intVal, $type)
    {
        $sostatus = $this->statusString($type);
        $strStat = '';
        $noofpickrows = sizeof($sostatus);
        for ($i = 0; $i < $noofpickrows; $i++) {
            $pickListValue = $sostatus[$i];
            if ($this->getStatusChecked($pickListValue, $intVal, $type)) {
                $strStat .= $pickListValue . ",";
            }
        }
        return $strStat;
    }
}
