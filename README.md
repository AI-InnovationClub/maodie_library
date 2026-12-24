# 耄耋的图书馆

<img src="assets/site-logo.svg" alt="耄耋的图书馆标志" width="112" height="112">

## 题目描述

我们找到了黑客耄耋遗留下来的一个网页，貌似已经废弃了，但是我们还能找到很多有用的信息

## flag

aicx{hajimi_success_beautiful}

## 备注

此题为**2025届AI创新社网安队内部选拔赛**

## Docker 与 CI/CD

在项目根目录构建并启动：

```sh
docker build -f docker/Dockerfile -t maodie-library:local .
docker run --rm -p 127.0.0.1:30000:80 -e 'GZCTF_FLAG=flag{local_test}' maodie-library:local
```

访问 <http://localhost:30000/>。

向 `main` 推送时，GitHub Actions 发布 `ghcr.io/<owner>/<repo>:latest`，GitLab CI 发布 `$CI_REGISTRY_IMAGE:latest`。
GitHub 使用内置 `GITHUB_TOKEN`，需允许 Actions 写入对应的 GHCR 包；GitLab 需启用 Container Registry，并配置支持 TLS DinD 的特权 Docker Runner（共享 `/certs/client`）。
