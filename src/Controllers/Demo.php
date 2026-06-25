<?php

namespace Controllers;
use Views\Renderer;

const DEMO_VIEW = "demo/page";


class Demo extends PublicController{
  function run(): void
  {
    Renderer::render(DEMO_VIEW, []);
  }
}