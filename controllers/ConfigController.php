<?php

/**
 * @link https://www.humhub.org/
 * @copyright Copyright (c) HumHub GmbH & Co. KG
 * @license https://www.humhub.com/licences
 */

namespace humhub\modules\onlineUsers\controllers;

use humhub\modules\admin\components\Controller;
use humhub\modules\onlineUsers\models\Config;
use Yii;

class ConfigController extends Controller
{
    public function actionIndex()
    {
        $config = new Config();

        if ($config->load(Yii::$app->request->post()) && $config->save()) {
            $this->view->saved();
        }

        return $this->render('index', [
            'config' => $config,
        ]);
    }
}
