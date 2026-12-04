---
view: components.packages.package-hero
badges:
  - label: Laravel Package
    color: blue
  - label: "{package.latestVersionLabel}"
    color: green
  - label: "{package.license} License"
    color: purple
  - label: "{package.downloadsShort}+ downloads"
    color: blue
  - label: AI Ready · Laravel Boost
    color: violet
eyebrow: "{package.name}"
title: Copy the whole graph
highlight: not just the model
buttons:
  - label: View Full Documentation
    href: "{card.docsUrl}"
    style: primary
    icon: arrow-right
  - label: View on GitHub
    href: "{package.githubUrl}"
    style: ghost
    external: true
install: "{card.install}"
labels:
  copy: Copy
  copied: Copied!
---

Deep Replicate turns Eloquent's one-model `replicate()` into a full graph copy. You choose which relations are copied, reused or skipped, and the package inserts the new records, rewrites their keys, recreates the pivot rows, and commits it all in one transaction. It is AI ready: `php artisan boost:install` teaches your coding agent the whole package through Laravel Boost.
