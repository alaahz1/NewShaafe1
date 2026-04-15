<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\PatientAppointmentInvitee]].
 *
 * @see \common\models\PatientAppointmentInvitee
 */
class PatientAppointmentInviteeQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\PatientAppointmentInvitee[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\PatientAppointmentInvitee|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
    
    public function byAppointmentId($value) {
        return $this->andWhere('appointment_id = :appointment_id', ['appointment_id' => $value]);
    }
    
    public function byInviteId($value) {
        return $this->andWhere('invitee_id = :invitee_id', ['invitee_id' => $value]);
    }
    
}
