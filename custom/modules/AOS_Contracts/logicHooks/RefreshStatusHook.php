<?php

class RefreshStatusHook
{
    public function refreshStatus($bean, $event, $arguments)
    {
        $bean->status_c = $bean->status;
    }
}
