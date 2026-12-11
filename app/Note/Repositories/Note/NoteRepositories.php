<?php

namespace App\Note\Repositories\Note;

use Illuminate\Support\Facades\DB;

class NoteRepositories implements NoteInterface
{
    public function encryptPassword($pass)
    {
        $masala = env("APP_SECRET_MASALA");
        return hash_hmac("sha256", (string) $pass, (string) $masala);
    }

    public function verifyPassword($pass, $stored)
    {
        $modern = $this->encryptPassword($pass);
        if (hash_equals((string) $stored, (string) $modern)) {
            return 'v2';
        }

        $legacy = hash('sha256', (string) env('APP_SECRET_MASALA') . (string) $pass);
        return hash_equals((string) $stored, (string) $legacy) ? 'legacy' : false;
    }

    public function create($note)
    {
        $name = $note['name'];
        $note_type = $note['type'];
        $password = $note['password'];
        $password_salt = $note['password_salt'] ?? null;
        if (empty($note_type)) {
            $note_type = "Public";
        }
        $note_type = ucfirst($note_type);
        $password = $this->encryptPassword($password);

        $noteInsert = [
            "slug" => $name,
            "type" => $note_type,
            "password" => $password,
            "password_salt" => $password_salt,
            "status" => 1,
            "createdon" => time()
        ];
        $objNote = DB::table('notes')
            ->insert($noteInsert);
        return $objNote;
    }
    public function update($slug, $note, $tabs)
    {
        $note_type = $note['type'];
        $password = $note['password'];
        $password_salt = $note['password_salt'] ?? null;
        if (empty($note_type)) {
            $note_type = "Public";
        }
        $note_type = ucfirst($note_type);
        $password = $this->encryptPassword($password);

        $noteUpdate = array();
        if ($note_type) {
            $noteUpdate["type"] = $note_type;
        }
        if ($password) {
            $noteUpdate["password"] = $password;
        }
        if ($password_salt) {
            $noteUpdate["password_salt"] = $password_salt;
        }
        //TODO:: Make it a transaction
        $objNote = DB::table("notes")
            ->where("slug", $slug)
            ->update($noteUpdate);
        //Update Tabs as well
        if ($tabs != null) {
            foreach ($tabs as $tab) {
                $tabid = isset($tab["id"]) ? $tab["id"] : null;
                $notes = $this->getTabById($slug, $tabid);
                if ($notes != null) {
                    $this->updateTab($slug, $tabid, $tab);
                }
            }
        }
        return $objNote;
    }

    public function getNoteBySlug($slug)
    {
        return DB::table('notes')->where('slug', $slug)->first();
    }

    public function getTabsBySlug($slug)
    {
        return DB::table("notes_tab")
            ->select("id", "slug", "title", "content_format", "visibility", "order_index", "createdon", "modifiedon", "status", "parent_id")
            ->where("slug", $slug)
            ->orderBy("order_index", "asc")
            ->get();
    }
    public function getTabById($slug, $tabid)
    {
        return DB::table("notes_tab")
            ->where("slug", $slug)
            ->where("id", $tabid)
            ->first();
    }
    public function getTabsByIds($slug, $tabids)
    {
        return DB::table("notes_tab")
            ->where("slug", $slug)
            ->whereIn("id", $tabids)
            ->get();
    }
    public function addTab($slug, $tab)
    {
        $max_id = DB::table("notes_tab")
            ->where("slug", $slug)
            ->selectRaw("COALESCE(MAX(id),0) as max_id")
            ->pluck("max_id")
            ->first();

        $tab_title = $tab["title"];
        $tab_content = $tab["content"];
        $content_format = $tab["content_format"] ?? "markdown";
        if ($content_format !== "markdown") {
            $content_format = "markdown";
        }
        $tab_visibility = $tab["visibility"];
        $tab_order_index = $tab["order_index"];
        if ($tab_visibility == null) {
            $tab_visibility = 1;
        }
        if ($tab_order_index == null) {
            $tab_order_index = 1;
        }

        $tabInsert = [
            "id" => $max_id + 1,
            "slug" => $slug,
            "title" => $tab_title,
            "content" => $tab_content,
            "content_format" => $content_format,
            "visibility" => $tab_visibility,
            "order_index" => $tab_order_index,
            "status" => 1,
            "createdon" => time()
        ];

        $objTab = DB::table('notes_tab')
            ->insert($tabInsert);
        return $this->getTabById($slug, $tabInsert['id']);
    }

    public function updateTab($slug, $tabid, $tab)
    {

        $tab_title = $tab["title"];
        $tab_content = $tab["content"];
        $content_format = $tab["content_format"] ?? null;
        if ($content_format !== null && $content_format !== "markdown") {
            $content_format = "markdown";
        }
        $tab_visibility = $tab["visibility"];
        $tab_order_index = $tab["order_index"];
        $tabUpdate = [
            "modifiedon" => time()
        ];
        if ($tab_title) {
            $tabUpdate["title"] = $tab_title;
        }
        // An empty Markdown document is a valid edit and must be persisted.
        if (array_key_exists("content", $tab) && $tab_content !== null) {
            $tabUpdate["content"] = $tab_content;
        }
        if ($content_format !== null) {
            $tabUpdate["content_format"] = $content_format;
        }
        if (in_array($tab_visibility, [0, 1], true)) {
            $tabUpdate["visibility"] = $tab_visibility;
        }
        if ($tab_order_index) {
            $tabUpdate["order_index"] = $tab_order_index;
        }
        $updated = DB::table("notes_tab")
            ->where("slug", $slug)
            ->where("id", $tabid)
            ->update($tabUpdate);
        return $updated;
    }

    public function deleteTab($slug, $tabid)
    {

        $deleted = DB::table("notes_tab")
            ->where("slug", $slug)
            ->where("id", $tabid)
            ->delete();
        return $deleted;
    }

    public function delete($slug)
    {
        DB::table("notes_tab")
            ->where("slug", $slug)
            ->delete();
        DB::table("notes")
            ->where("slug", $slug)
            ->delete();
    }
}
