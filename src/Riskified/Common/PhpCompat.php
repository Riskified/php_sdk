<?php

/**
 * Copyright 2013-2026 Riskified.com, Inc. or its affiliates. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License").
 * You may not use this file except in compliance with the License.
 * A copy of the License is located at
 *
 * http://www.apache.org/licenses/LICENSE-2.0.html
 *
 * or in the "license" file accompanying this file. This file is distributed
 * on an "AS IS" BASIS, WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either
 * express or implied. See the License for the specific language governing
 * permissions and limitations under the License.
 */

namespace Riskified\Common;

/**
 * Class PhpCompat
 * Wrappers for native functions whose behaviour is deprecated in newer PHP versions
 * while the SDK still supports older ones (composer.json: php >= 7.0).
 * @package Riskified\Common
 */
class PhpCompat {
    /**
     * Passing null to a non-nullable string parameter of an internal function is
     * deprecated since PHP 8.1. Coerce it to '' (the pre-8.1 behaviour) explicitly.
     *
     * @param mixed $value
     * @return mixed
     */
    private static function nullToEmptyString($value) {
        return $value === null ? '' : $value;
    }

    /**
     * @param mixed $date
     * @return int|false
     */
    public static function strtotime($date) {
        return strtotime(self::nullToEmptyString($date));
    }

    /**
     * @param string $pattern
     * @param mixed $subject
     * @return int|false
     */
    public static function preg_match($pattern, $subject) {
        return preg_match($pattern, self::nullToEmptyString($subject));
    }

    /**
     * @param mixed $json
     * @param bool $assoc
     * @return mixed
     */
    public static function json_decode($json, $assoc = false) {
        return json_decode(self::nullToEmptyString($json), $assoc);
    }
}
