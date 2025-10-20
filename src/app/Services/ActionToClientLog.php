<?php

namespace App\Services;

use hisorange\BrowserDetect\Exceptions\Exception;

class ActionToClientLog
{
    /**
     * @throws Exception
     */
    public function createLog($userId, $clientId, $model = null, $modelId = null, $comment = null)
    {
        $log = new \App\Models\ActionToClientLog();
        if ($model && !class_exists($model)) {
            throw new Exception('Model not Exists');
        }
        $log->user_id = $userId;
        $log->client_id = $clientId;
        $log->model_type = $model;
        $log->model_id = $modelId;
        $log->comment = $comment;
        $log->save();
    }
}
