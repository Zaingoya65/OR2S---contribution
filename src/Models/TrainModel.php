<?php

namespace App\Models;

use App\Core\Model;

class TrainModel extends Model
{
    public function getAllStops()
    {
        return $this->fetchAll("SELECT ord, stop_code, stop_name FROM stops");
    }

    public function getClasses(int $limit = 8)
    {
        // Note: Using casting in PHP, ensure limit is safe if used in query directly or bind it
        // LIMIT accepts integer parameters in PDO emulated mode sometimes, but safely we can just use the int
        return $this->fetchAll("SELECT class_id, class_name FROM train_class LIMIT $limit");
    }

    public function getQuotas(int $limit = 7)
    {
        return $this->fetchAll("SELECT quota_id, quota_name FROM train_quota LIMIT $limit");
    }


    public function searchTrains($from, $to)
    {
        $sql = "SELECT * FROM trains 
                LEFT JOIN stops ON stops.stop_id = trains.id 
                LEFT JOIN train_class ON train_class.class_id = trains.id 
                LEFT JOIN train_quota ON train_quota.quota_id = trains.id 
                LEFT JOIN timetable ON timetable.train_id = trains.id 
                WHERE (schedule_from = :from AND schedule_to = :to 
                   OR schedule_from = :to2 AND schedule_to = :from2)";
                   
        return $this->fetchAll($sql, [
            'from' => $from,
            'to' => $to,
            'to2' => $to,
            'from2' => $from
        ]);
    }

    public function getStopById($id)
    {
        return $this->fetch("SELECT * FROM stops WHERE ord = :id", ['id' => $id]);
    }

    public function getClassById($id)
    {
        return $this->fetch("SELECT * FROM train_class WHERE class_id = :id", ['id' => $id]);
    }

    public function getQuotaById($id)
    {
        return $this->fetch("SELECT * FROM train_quota WHERE quota_id = :id", ['id' => $id]);
    }

    public function getAllBerths()
    {
        return $this->fetchAll("SELECT id, name FROM berth");
    }

    public function getTrainSchedule($trainNum)
    {
        $sql = "SELECT * FROM trains LEFT JOIN timetable ON timetable.train_id=trains.id WHERE trains.train_num = :train_num";
        return $this->fetchAll($sql, ['train_num' => $trainNum]);
    }

    public function getTrainDetails($trainNum)
    {
        return $this->fetch("SELECT * FROM trains WHERE train_num = :train_num", ['train_num' => $trainNum]);
    }

    public function getStopsByDivision($divisionId)
    {
        return $this->fetchAll("SELECT * FROM stops WHERE division_id = :division_id AND ord <> 0 ORDER BY ord", ['division_id' => $divisionId]);
    }
}
