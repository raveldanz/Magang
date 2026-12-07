<?php

namespace Tests\Feature\Chat;

use App\Services\Chat\ChatAttachmentStorage;
use App\Services\Chat\ChatContactDirectory;
use App\Services\Settings\SystemSettings;
use Illuminate\Http\UploadedFile;

class CommunicationChatSettingsTest extends ChatTestCase
{
    public function test_contact_switch_limits_new_student_chats_and_keeps_existing_threads(): void
    {
        $old = $this->startConversation($this->studentA, $this->dosenA);
        app(SystemSettings::class)->save([
            'komunikasi.chat.kontak_dosen' => false,
            'komunikasi.chat.kontak_mentor' => false,
        ], $this->superAdmin);
        $directory = app(ChatContactDirectory::class);
        $this->assertFalse($directory->canContact($this->studentA, $this->dosenA));
        $this->assertTrue($directory->canContact($this->studentA, $this->adminX));
        $this->assertTrue($directory->canContact($this->mentorX, $this->studentA));
        $this->actingAs($this->studentA)->postJson(route('chat.start'), ['user_id' => $this->mentorX->id])->assertForbidden();
        $this->assertSame($old, $this->startConversation($this->studentA, $this->dosenA));
        $this->sendMessage($this->studentA, $old, ['body' => 'Terima kasih'])->assertCreated();
    }

    public function test_upload_voice_and_group_limits_are_applied_by_the_server(): void
    {
        $id = $this->startConversation($this->studentA, $this->mentorX);
        app(SystemSettings::class)->save([
            'komunikasi.chat.lampiran_document' => false,
            'komunikasi.chat.max_upload_kb' => 25,
            'komunikasi.chat.max_files_per_message' => 1,
            'komunikasi.chat.voice' => false,
            'komunikasi.chat.group_max_members' => 2,
        ], $this->superAdmin);
        $this->assertSame(25, ChatAttachmentStorage::maxUploadKb());
        $this->assertNotContains('pdf', ChatAttachmentStorage::allowedExtensions());
        $this->sendMessage($this->studentA, $id, ['files' => [UploadedFile::fake()->create('a.pdf', 2, 'application/pdf')]])->assertJsonValidationErrors('files.0');
        $this->sendMessage($this->studentA, $id, ['voice' => 1, 'files' => [UploadedFile::fake()->create('a.webm', 2, 'video/webm')]])->assertJsonValidationErrors('voice');
        $this->actingAs($this->superAdmin)->postJson(route('chat.api.groups.store'), ['title' => 'Kelompok', 'member_ids' => [$this->mentorX->id, $this->studentA->id]])->assertJsonValidationErrors('member_ids');
    }
}
