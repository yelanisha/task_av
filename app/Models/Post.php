<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use App\Models\Like;

class Post extends Model
{
    use HasFactory;
    protected $fillable = [
        'image',
        'text',
        'user_id',
    ];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'post_id');
    }
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function likedByUser(User $user)
    {
        return $this->likes()->where('user_id', $user->id)->exists();
    }

    public function makeLikes($user_id,$post_id)
    {
        ///$user_id = 0;
        $collection = DB::table('likes')->where('user_id', '=', $user_id)->get();
        /*Like::create([
            'post_id' => $post_id,
            'user_id' => $user_id
        ]);*/
        //dd($querry)

        if($collection->isEmpty())
        {
            //dd("Null");
            Like::create([
                'post_id' => $post_id,
                'user_id' => $user_id
            ]);
            /*$arr = array(
                'post_id' => $post_id,
                'user_id' => $user_id
            );
            //dd($arr);
            DB::table('likes')->insert($arr);*/
            
            return;
            //dd(10);
        }

        DB::table('likes')->where('user_id', '=', $user_id)->delete();
        //dd("not null");

        return;
        //dd($querry);
    }
}
