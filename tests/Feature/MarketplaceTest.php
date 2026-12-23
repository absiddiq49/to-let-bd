<?php
namespace Tests\Feature;
use App\Models\{Listing,User,Report,ModerationLog};
use App\Services\OtpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{Storage,Cache,Hash};
use Tests\TestCase;
class MarketplaceTest extends TestCase {
    use RefreshDatabase;
    private function user(string $phone='01700000001'):User {return User::create(['name'=>'User','phone'=>$phone]);}
    private function listing(User $owner,string $status='approved'):Listing{
        $l=new Listing(['title'=>'ঢাকার বাসা','district'=>'ঢাকা','area'=>'মিরপুর','type'=>'ফ্যামিলি বাসা','rent'=>15000]);
        $l->forceFill(['user_id'=>$owner->id,'status'=>$status,'expires_at'=>now()->addDays(30)])->save();return $l;
    }
    private function admin():User {$u=User::create(['name'=>'Admin','email'=>'admin@example.test','password'=>'test-password-not-real','phone'=>'01700000009']);$u->forceFill(['role'=>'admin'])->save();return $u;}
    public function test_guest_sees_live_listings_only_and_phone_is_hidden():void{
        $u=$this->user();$l=$this->listing($u);$pending=$this->listing($u,'pending');$expired=$this->listing($u);
        $expired->forceFill(['expires_at'=>now()->subDay()])->save();
        $this->get('/')->assertOk()->assertViewHas('listings',fn($p)=>$p->total()===1);
        $this->get(route('listings.show',$l))->assertOk()->assertDontSee($u->phone);
        $this->get(route('listings.show',$pending))->assertNotFound();
        $this->get(route('listings.show',$expired))->assertNotFound();
    }
    public function test_owner_can_submit_and_edit_only_own_listing():void{
        $u=$this->user();$other=$this->user('01700000002');$l=$this->listing($other);
        $payload=['title'=>'নতুন বাসা','district'=>'ঢাকা','area'=>'মিরপুর','type'=>'ফ্যামিলি বাসা','rent'=>12000];
        $this->actingAs($u)->post(route('listings.store'),$payload)->assertRedirect(route('mine'));
        $mine=Listing::whereUserId($u->id)->firstOrFail();
        $this->assertSame('pending',$mine->status);
        $this->put(route('listings.update',$l),$payload)->assertForbidden();
        $this->delete(route('listings.destroy',$l))->assertForbidden();
        $this->put(route('listings.update',$mine),array_merge($payload,['rent'=>14000]))->assertRedirect(route('mine'));
        $this->assertDatabaseHas('listings',['id'=>$mine->id,'rent'=>14000,'status'=>'pending']);
    }
    public function test_favorites_reports_and_admin_moderation():void{
        $u=$this->user();$other=$this->user('01700000002');$l=$this->listing($other);
        $this->actingAs($u)->post(route('listings.favorite',$l))->assertRedirect();
        $this->assertDatabaseHas('favorites',['user_id'=>$u->id,'listing_id'=>$l->id]);
        $this->post(route('listings.report',$l),['reason'=>'incorrect'])->assertRedirect();
        $this->post(route('listings.report',$l),['reason'=>'incorrect'])->assertRedirect();
        $this->assertSame(1,$l->reports()->count());
        $this->get(route('admin.index'))->assertForbidden();
        $this->post(route('admin.moderate',$l),['action'=>'reject','note'=>'Test'])->assertForbidden();
        $admin=$this->admin();$this->actingAs($admin)->post(route('admin.moderate',$l),['action'=>'reject','note'=>'Incorrect information'])->assertRedirect(route('admin.index'));
        $this->assertSame('rejected',$l->fresh()->status);$this->assertDatabaseHas('moderation_logs',['listing_id'=>$l->id,'admin_id'=>$admin->id,'action'=>'reject']);
        $this->post(route('admin.moderate',$l),['action'=>'approve'])->assertRedirect(route('admin.index'));
        $this->assertTrue($l->fresh()->isLive());
        $this->post(route('admin.resolve',[$l,$l->reports()->first()]))->assertRedirect();
        $this->assertNotNull($l->reports()->first()->resolved_at);
    }
    public function test_otp_is_consumed_and_admin_requires_separate_challenge():void {
        Cache::put('otp:user:01700000001',Hash::make('123456'),300);
        $otp=app(OtpService::class);$this->assertTrue($otp->verify('01700000001','123456'));
        $this->assertFalse($otp->verify('01700000001','123456'));
        Cache::put('otp:admin:01700000009',Hash::make('123456'),300);
        $this->assertFalse($otp->verify('01700000009','123456','user'));
        $admin=$this->admin();
        $this->withSession(['admin_challenge'=>['id'=>$admin->id,'expires'=>now()->addMinute()->timestamp]])->post(route('admin.verify'),['code'=>'123456'])->assertRedirect(route('admin.index'));
        $this->assertAuthenticatedAs($admin);
    }
    public function test_visit_request_wanted_post_and_admin_badges():void {
        $owner=$this->user('01700000010');
        $tenant=$this->user('01700000011');
        $l=$this->listing($owner);

        $this->actingAs($tenant)->post(route('visits.store',$l),[
            'preferred_date'=>now()->addDays(2)->format('Y-m-d'),
            'preferred_time'=>'morning',
            'message'=>'বাসা দেখতে চাই',
        ])->assertRedirect();
        $visit=$l->visits()->firstOrFail();
        $this->assertSame('pending',$visit->status);

        $this->actingAs($owner)->post(route('visits.respond',$visit),['status'=>'accepted'])->assertRedirect();
        $this->assertSame('accepted',$visit->fresh()->status);

        $this->actingAs($tenant)->post(route('wanted.store'),[
            'title'=>'মিরপুরে ২ বেডের বাসা চাই',
            'district'=>'ঢাকা',
            'area'=>'মিরপুর ১০',
            'type'=>'ফ্যামিলি বাসা',
            'tenant_preference'=>'family',
            'max_budget'=>18000,
        ])->assertRedirect(route('wanted.index'));
        $this->assertDatabaseHas('wanted_posts',['user_id'=>$tenant->id,'max_budget'=>18000,'status'=>'active']);

        $admin=$this->admin();
        $this->actingAs($admin)->post(route('admin.toggle-verify',$l))->assertRedirect();
        $this->post(route('admin.toggle-feature',$l))->assertRedirect();
        $this->assertTrue($l->fresh()->is_verified);
        $this->assertTrue($l->fresh()->is_featured);

        $this->get(route('sitemap'))->assertOk()->assertSee(route('listings.show',$l),false);
    }
    public function test_rented_listing_is_hidden_from_public_and_month_filter_works():void {
        $owner=$this->user('01700000020');
        $other=$this->user('01700000021');
        $liveNow=$this->listing($owner);
        $liveNow->forceFill(['title'=>'এখনই খালি বাসা','available_from'=>now()->toDateString()])->save();

        $nextMonthDate=now()->startOfMonth()->addMonth();
        $liveNext=$this->listing($owner);
        $liveNext->forceFill(['title'=>'আগামী মাসের বাসা','available_from'=>$nextMonthDate->toDateString()])->save();

        $rented=$this->listing($owner,'rented');
        $rented->forceFill(['title'=>'ভাড়া হয়ে যাওয়া বাসা'])->save();

        $this->get('/')->assertOk()->assertSee('এখনই খালি বাসা')->assertSee('আগামী মাসের বাসা')->assertDontSee('ভাড়া হয়ে যাওয়া বাসা');
        $this->get(route('listings.show',$rented))->assertNotFound();
        $this->actingAs($other)->get(route('listings.show',$rented))->assertNotFound();
        $this->actingAs($owner)->get(route('listings.show',$rented))->assertOk();
        $this->get(route('sitemap'))->assertOk()->assertDontSee(route('listings.show',$rented),false);

        $this->get('/?month=now')->assertOk()->assertSee('এখনই খালি বাসা')->assertDontSee('আগামী মাসের বাসা');
        $this->get('/?month='.$nextMonthDate->format('Y-m'))->assertOk()->assertSee('আগামী মাসের বাসা')->assertDontSee('এখনই খালি বাসা');
    }
}
