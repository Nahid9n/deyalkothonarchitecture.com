<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ClientProject extends Model
{
    protected $fillable = ['client_name','title','image','category','location','year','description','serial','status','slug','details','client_details'];

    public function images() { return $this->hasMany(ClientProjectImage::class); }
}
