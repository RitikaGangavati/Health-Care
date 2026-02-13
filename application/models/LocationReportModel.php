<?php


class LocationReportModel extends CI_Model{

    //inner join
    public function innerJoinCities(){
        return $this->db
            ->select('cities.city_name, states.state_name, countries.country_name')
            ->from('cities')
            ->join('states','states.id = cities.state_id AND states.status=1')
            ->join('countries','countries.id = states.country_id AND countries.status=1')
            ->get()->result();
    }

    // Left Join
    public function leftJoinCities(){
        return $this->db
            ->select('cities.city_name, states.state_name, countries.country_name')
            ->from('cities')
            ->join('states','states.id = cities.state_id AND states.status=1','left')
            ->join('countries','countries.id = states.country_id AND countries.status=1','left')
            ->get()->result();
    }

    //Countries without states
    public function countriesWithoutState(){
        return $this->db
        ->select('countries.country_name')
        ->from('countries')
        ->JOIN('states','states.country_id = countries.id AND states.status = 1 ','left')
        ->where('states.id IS NULL')
        ->get()->result();
    }

    // Count states per country

public function stateCount(){
    return $this->db
        ->select('countries.country_name, COUNT(states.id) AS total_state')
        ->from('countries')
        ->join('states','states.country_id = countries.id AND states.status = 1','left')
        ->group_by('countries.id')
        ->get()->result();
}

public function cityCount(){
    return $this->db
        ->select('states.state_name, COUNT(cities.id) AS total_city')
        ->from('states')
        ->join('cities','cities.state_id = states.id AND cities.status = 1','left')
        ->group_by('states.id')
        ->get()->result();
}

public function filterCity(){
    return $this->db
        ->select('cities.city_name')
        ->from('cities')
        ->join('states','states.id = cities.state_id AND states.status=1')
        ->where('states.country_id=2')
        ->get()->result();
}


}

?>