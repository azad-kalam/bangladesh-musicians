<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyUsersTable extends Migration
{

    public function up()
    {
        Schema::table('users', function (Blueprint $table) {

            // পুরাতন column remove
            $table->dropColumn([
                'username',
                'facebook_id',
                'google_id',
                'nid_image',
                'driving_license_image',
                'passport_image',
                'tax_verify_status',
                'campaign_permission',
                'user_verify_nid',
                'user_verify_address',
                'user_verify_status',
                'phone',
                'address',
                'state',
                'city',
                'zipcode',
                'country_id',
                'image',
                'monthly_income',
                'income_source',
            ]);

        });
    }
}
