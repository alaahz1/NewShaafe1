<?php

namespace api\models;

use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "question_options".
 *
 * @property integer $id
 * @property integer $question_id
 * @property integer $is_default
 * @property string $name
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Question $question
 */
class QuestionOptions extends \common\models\QuestionOptions
{
    
}
