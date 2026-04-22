<?php
class Game{
    public $game_id;
    public $title;
    public $description;
    public $released_at;
    public $persenal_rating;
    public $genre_id;
    public $platform_id;
    public $rawg_id;
    public $rawg_rating;
    public $created_at;
    public $updated_at;
    public function __construct($game_id,$title,$description,$released_at,$persenal_rating,$genre_id,$platform_id, $rawg_id,$rawg_rating,$created_at,$updated_at)
    {
        $this->game_id=$game_id;
        $this->title=$title;
        $this->description=$description;
        $this->released_at=$released_at;
        $this->persenal_rating=$persenal_rating;
        $this->genre_id=$genre_id;
        $this->platform_id=$platform_id;
        $this->rawg_id=$rawg_id;
        $this->rawg_rating=$rawg_rating;
        $this->created_at=$created_at;
        $this->updated_at=$updated_at;

    }
}