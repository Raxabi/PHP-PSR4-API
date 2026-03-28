<?php

namespace Handler;
use Handler\Encoder;

/**
 * This class define methods which allows to respond to a request
 */
class RequestHandler {
  private Repository $_repo;

  public function __construct(Repository $repo) {
    $this->_repo = $repo;
  }

  /**
   * Summary of handle
   * @param array{
   *  field: string,
   *  value: mixed
   * } $where
   *
   * @return array{
   *  http_code: int,
   *  content: mixed
   * }
   */
  public function handle(array $where): array {
    $data = $this->_repo->get($where);
    $encoded_data = Encoder::convert_to_utf8($data);
    return ["http_code" => 200, "content" => $encoded_data];
  }
}
