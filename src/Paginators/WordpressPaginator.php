<?php

declare(strict_types=1);

namespace SchemaTransformer\Paginators;

use SchemaTransformer\Interfaces\AbstractPaginator;
use SchemaTransformer\Util\HttpUtils;

final class WordpressPaginator implements AbstractPaginator
{
    public function getNext(string $previous, array $headers, array $response): string | false
    {
        // Header names are case-insensitive: HTTP/2 sends "link", HTTP/1.1 usually "Link".
        $headers = array_change_key_case($headers, CASE_LOWER);
        if (array_key_exists("link", $headers)) {
            $components = explode(',', $headers["link"]);
            foreach ($components as $row) {
                [$rel, $url] = HttpUtils::getLink($row);
                // Find the link of the next page
                if ($rel == "next") {
                    return $url;
                }
            }
        }
        return false;
    }
}
