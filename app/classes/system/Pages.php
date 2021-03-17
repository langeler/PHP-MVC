<?php

class Pages extends Obj
{
  private $defaultPages = [];

  public function __construct()
  {
    parent::__construct();

    $this->defaultPages = [
      "index" => [
        "private" => 0,
        "isAllowedToBePublic" => true,
      ],
      "login" => [
        "private" => 0,
        "isAllowedToBePublic" => true,
        "isAllowedToBePrivate" => false,
      ],
      "forgot-password" => [
        "private" => 0,
        "isAllowedToBePublic" => true,
      ],
      "recover-password" => [
        "private" => 0,
        "isAllowedToBePublic" => true,
      ],
      "register" => [
        "private" => 0,
        "isAllowedToBePublic" => true,
      ],
      "resend-activation" => [
        "private" => 0,
        "isAllowedToBePublic" => true,
      ],
      "account" => [
        "private" => 1,
        "isAllowedToBePublic" => false,
      ],
      "admin_configuration" => [
        "private" => 1,
        "isAllowedToBePublic" => false,
      ],
      "admin_pages" => [
        "private" => 1,
        "isAllowedToBePublic" => false,
      ],
      "admin_permissions" => [
        "private" => 1,
        "isAllowedToBePublic" => false,
      ],
      "admin_users" => [
        "private" => 1,
        "isAllowedToBePublic" => false,
      ],
    ];
  }

  public function checkForNewPages()
  {
    $pages = $this->defaultPages;

    $savedPages = $this->getDb()->getList("pages", ["name", "id"]);

    $availablePages = Utils::getDirectoryFiles(VIEWS_DIR);

    foreach ($availablePages as $p) {
      if (!isset($pages[$p])) {
        $pages[$p] = [
          "private" => 0,
        ];
      }
    }

    //save new pages if found
    foreach ($pages as $p => $v) {
      if (isset($savedPages[$p])) {
        continue;
      }

      $pid = $this->getDb()->insert("pages", [
        "name" => $p,
        "private" => $v["private"],
      ]);

      if ($pid) {
        //add admin permission to new pages
        Permissions::make()->assignPermissionToPage(1, $pid);
      }
    }

    $savedPages = $this->getDb()->getList("pages", ["name", "id"]);

    foreach ($savedPages as $pn => $id) {
      if (!isset($pages[$pn])) {
        //delete unused page
        $res = $this->getDb()->delete("pages", [
          "where" => [
            "name" => $pn,
          ],
        ]);

        //delete all permissions associated with this page
        if ($res) {
          $this->getDb()->query(
            sprintf(
              "DELETE FROM %spages_permissions WHERE page_id = ? ",
              $this->getDb()->getPrefix()
            ),
            [$id]
          );
        }
      }
    }

    return $this->getAll();
  }

  public function getAll($type = null)
  {
    if ($type === "list") {
      return $this->getDb()->getList("pages", ["id", "name"]);
    }

    return $this->getDb()->get("pages", [
      "order" => ["id", "asc"],
    ]);
  }

  public function get($value, $field = "id")
  {
    return $this->getDb()->getOne("pages", [
      "where" => [
        $field => $value,
      ],
    ]);
  }

  public function isAllowedToBePrivate($id)
  {
    $page = $this->get($id);

    if (empty($page)) {
      return null;
    }

    $pageName = $page["name"];

    if (
      isset(
        $this->defaultPages[$pageName],
        $this->defaultPages[$pageName]["isAllowedToBePrivate"]
      )
    ) {
      return $this->defaultPages[$pageName]["isAllowedToBePrivate"];
    }

    return true;
  }

  public function isAllowedToBePublic($id)
  {
    $page = $this->get($id);

    if (empty($page)) {
      return null;
    }

    $pageName = $page["name"];

    if (
      isset(
        $this->defaultPages[$pageName],
        $this->defaultPages[$pageName]["isAllowedToBePublic"]
      )
    ) {
      return $this->defaultPages[$pageName]["isAllowedToBePublic"];
    }

    return true;
  }
}
