<?php 
use yii\helpers\Html;
use yii\widgets\ActiveForm;    

$form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']], [
                                'enableAjaxValidation' => false,
                                'enableClientValidation' => true,
                    ]);
          
?>         
        <?= $form->field($model, 'imageFiles[]')->fileInput(['multiple' => true, 'accept' => 'image/*']) ?>
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => 'btn btn-warning']) ?>
          <?php ActiveForm::end();  die; ?>